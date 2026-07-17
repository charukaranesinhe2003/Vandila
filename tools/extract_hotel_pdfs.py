#!/usr/bin/env python3
"""Create a reproducible, non-destructive inventory of the hotel contract PDFs."""

from __future__ import annotations

import hashlib
import json
import re
from pathlib import Path

import fitz
import pdfplumber
from PIL import Image, ImageDraw


SOURCE_DIR = Path(r"F:\CHANDILA\Vandila\tours")
OUTPUT_DIR = Path(__file__).resolve().parents[1] / "data" / "pdf_extraction"


def sha256(path: Path) -> str:
    digest = hashlib.sha256()
    with path.open("rb") as stream:
        for chunk in iter(lambda: stream.read(1024 * 1024), b""):
            digest.update(chunk)
    return digest.hexdigest()


def normalized_text_hash(text: str) -> str:
    normalized = re.sub(r"\s+", " ", text).strip().casefold()
    return hashlib.sha256(normalized.encode("utf-8")).hexdigest()


def render_contact_sheets(pdf_path: Path, key: str) -> list[str]:
    document = fitz.open(pdf_path)
    output = OUTPUT_DIR / "contact_sheets"
    output.mkdir(parents=True, exist_ok=True)
    rendered: list[Image.Image] = []
    for page_number, page in enumerate(document, start=1):
        pixmap = page.get_pixmap(matrix=fitz.Matrix(1.35, 1.35), alpha=False)
        image = Image.frombytes("RGB", (pixmap.width, pixmap.height), pixmap.samples)
        target_width = 700
        target_height = round(image.height * target_width / image.width)
        image = image.resize((target_width, target_height), Image.Resampling.LANCZOS)
        canvas = Image.new("RGB", (target_width, target_height + 34), "white")
        canvas.paste(image, (0, 34))
        ImageDraw.Draw(canvas).text((12, 10), f"Page {page_number}", fill="black")
        rendered.append(canvas)

    paths: list[str] = []
    for chunk_index in range(0, len(rendered), 4):
        chunk = rendered[chunk_index : chunk_index + 4]
        width = 1400
        row_heights = []
        for row_start in range(0, len(chunk), 2):
            row_heights.append(max(item.height for item in chunk[row_start : row_start + 2]))
        sheet = Image.new("RGB", (width, sum(row_heights)), "#d9d9d9")
        y = 0
        for row_index, row_start in enumerate(range(0, len(chunk), 2)):
            for column, item in enumerate(chunk[row_start : row_start + 2]):
                sheet.paste(item, (column * 700, y))
            y += row_heights[row_index]
        target = output / f"{key}_pages_{chunk_index + 1:02d}-{chunk_index + len(chunk):02d}.jpg"
        sheet.save(target, quality=88, optimize=True)
        paths.append(str(target.relative_to(OUTPUT_DIR.parent.parent)).replace("\\", "/"))
    document.close()
    return paths


def main() -> None:
    OUTPUT_DIR.mkdir(parents=True, exist_ok=True)
    text_dir = OUTPUT_DIR / "text"
    text_dir.mkdir(exist_ok=True)
    inventory: list[dict] = []

    for index, pdf_path in enumerate(sorted(SOURCE_DIR.rglob("*.pdf")), start=1):
        key = f"pdf_{index:02d}"
        warnings: list[str] = []
        page_texts: list[str] = []
        tables_by_page: list[int] = []
        images_by_page: list[int] = []
        status = "Successfully processed"
        try:
            with pdfplumber.open(pdf_path) as pdf:
                for page in pdf.pages:
                    text = page.extract_text(x_tolerance=2, y_tolerance=3) or ""
                    page_texts.append(text)
                    try:
                        tables_by_page.append(len(page.find_tables()))
                    except Exception as exc:  # malformed drawing paths should not lose the document
                        tables_by_page.append(0)
                        warnings.append(f"Table detection warning on page {page.page_number}: {exc}")
                    images_by_page.append(len(page.images))
            if any(not page.strip() for page in page_texts):
                status = "Partially processed"
                empty = [str(i + 1) for i, value in enumerate(page_texts) if not value.strip()]
                warnings.append("No extractable text on page(s): " + ", ".join(empty))
            combined = "\n\n".join(
                f"===== PAGE {page_number} =====\n{text}"
                for page_number, text in enumerate(page_texts, start=1)
            )
            (text_dir / f"{key}.txt").write_text(combined, encoding="utf-8")
            contact_sheets = render_contact_sheets(pdf_path, key)
        except Exception as exc:
            status = "Failed"
            warnings.append(str(exc))
            combined = ""
            contact_sheets = []

        inventory.append(
            {
                "document_key": key,
                "filename": pdf_path.name,
                "relative_path": str(pdf_path.relative_to(SOURCE_DIR)).replace("\\", "/"),
                "file_size_bytes": pdf_path.stat().st_size,
                "page_count": len(page_texts),
                "sha256": sha256(pdf_path),
                "normalized_text_sha256": normalized_text_hash(combined),
                "text_extraction_succeeded": bool(combined.strip()),
                "tables_detected": sum(tables_by_page) > 0,
                "table_count_by_page": tables_by_page,
                "images_detected": sum(images_by_page) > 0,
                "image_count_by_page": images_by_page,
                "processing_status": status,
                "extraction_warnings": warnings,
                "duplicate_document_possibility": False,
                "text_file": f"data/pdf_extraction/text/{key}.txt",
                "contact_sheets": contact_sheets,
            }
        )

    file_hashes: dict[str, list[str]] = {}
    text_hashes: dict[str, list[str]] = {}
    for item in inventory:
        file_hashes.setdefault(item["sha256"], []).append(item["document_key"])
        text_hashes.setdefault(item["normalized_text_sha256"], []).append(item["document_key"])
    for item in inventory:
        duplicates = set(file_hashes[item["sha256"]] + text_hashes[item["normalized_text_sha256"]])
        duplicates.discard(item["document_key"])
        if duplicates:
            item["duplicate_document_possibility"] = True
            item["possible_duplicates"] = sorted(duplicates)

    (OUTPUT_DIR / "pdf_inventory.json").write_text(
        json.dumps(inventory, indent=2, ensure_ascii=False), encoding="utf-8"
    )
    print(json.dumps({"pdf_count": len(inventory), "inventory": str(OUTPUT_DIR / 'pdf_inventory.json')}, indent=2))


if __name__ == "__main__":
    main()
