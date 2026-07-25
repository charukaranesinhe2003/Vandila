(function () {
  'use strict';
  const form = document.querySelector('[data-editor-form]');
  if (!form) return;

  let dirty = false;
  let submitting = false;
  const objectUrls = new Set();
  const saveState = document.querySelector('[data-save-state]');
  const sectionKeys = Array.from(document.querySelectorAll('[data-section]')).map(section => section.dataset.section);

  function markDirty() {
    if (submitting || dirty) return;
    dirty = true;
    if (saveState) { saveState.classList.add('is-dirty'); saveState.innerHTML = '<i class="fas fa-circle"></i> Unsaved changes'; }
  }

  function activateSection(key, focus) {
    if (!sectionKeys.includes(key)) return;
    document.querySelectorAll('[data-section]').forEach(section => section.classList.toggle('is-active', section.dataset.section === key));
    document.querySelectorAll('[data-section-target]').forEach(tab => { const active = tab.dataset.sectionTarget === key; tab.classList.toggle('is-active', active); tab.setAttribute('aria-selected', String(active)); });
    const mobile = document.querySelector('[data-mobile-nav]');
    if (mobile) mobile.value = key;
    const editor = document.querySelector('.hotel-editor');
    if (focus && editor) editor.scrollTo({ top: 0, behavior: 'smooth' });
    if (key === 'location') setTimeout(() => { updatePreviewMap(); previewMap?.invalidateSize(); }, 80);
    try { history.replaceState(null, '', '#' + key); } catch (_) {}
  }

  document.querySelectorAll('[data-section-target]').forEach(tab => tab.addEventListener('click', () => activateSection(tab.dataset.sectionTarget, true)));
  document.querySelector('[data-mobile-nav]')?.addEventListener('change', event => activateSection(event.target.value, true));
  const initialSection = location.hash.slice(1);
  if (sectionKeys.includes(initialSection)) activateSection(initialSection, false);

  function sectionProgress() {
    let complete = 0;
    document.querySelectorAll('[data-section]').forEach(section => {
      const required = (section.dataset.required || '').split(',').filter(Boolean);
      const hasErrors = !!section.querySelector('.is-invalid, .field-error');
      let done = required.every(name => {
        if (name === 'main_image_file') return !!form.querySelector('[name="existing_main_image"]')?.value || !!form.querySelector('[name="main_image_file"]')?.files.length;
        const fields = Array.from(section.querySelectorAll('[name="' + name + '"]'));
        return fields.length > 0 && fields.some(field => field.type === 'checkbox' || field.type === 'radio' ? field.checked : field.value.trim() !== '');
      });
      if (!required.length) done = !hasErrors;
      const state = document.querySelector('[data-section-target="' + section.dataset.section + '"] .section-state');
      state?.classList.toggle('is-complete', done && !hasErrors);
      state?.classList.toggle('has-errors', hasErrors);
      if (done && !hasErrors) complete++;
    });
    const label = document.querySelector('[data-progress-label]');
    if (label) label.textContent = complete + ' of ' + sectionKeys.length + ' sections complete';
    const bar = document.querySelector('[data-progress-bar]');
    if (bar) bar.style.width = (complete / sectionKeys.length * 100) + '%';
  }

  function createChip(container, value) {
    value = String(value || '').trim();
    if (!value) return;
    const existing = Array.from(container.querySelectorAll('.chip input')).some(input => input.value.toLowerCase() === value.toLowerCase());
    if (existing) return;
    const chip = document.createElement('span');
    chip.className = 'chip';
    const hidden = document.createElement('input'); hidden.type = 'hidden'; hidden.name = container.dataset.name; hidden.value = value;
    const text = document.createElement('span'); text.textContent = value;
    const remove = document.createElement('button'); remove.type = 'button'; remove.textContent = '×'; remove.setAttribute('aria-label', 'Remove ' + value);
    remove.addEventListener('click', () => { chip.remove(); markDirty(); sectionProgress(); });
    chip.append(hidden, text, remove);
    container.insertBefore(chip, container.querySelector(':scope > input[type="text"]'));
  }

  function setupChipInput(container) {
    if (container.dataset.ready) return;
    container.dataset.ready = '1';
    container.querySelectorAll('.chip button').forEach(button => button.addEventListener('click', () => { button.closest('.chip').remove(); markDirty(); sectionProgress(); }));
    const input = container.querySelector(':scope > input[type="text"]');
    if (!input) return;
    input.addEventListener('keydown', event => {
      if (event.key === 'Enter' || event.key === ',') { event.preventDefault(); createChip(container, input.value.replace(/,$/, '')); input.value = ''; markDirty(); }
      if (event.key === 'Backspace' && !input.value) container.querySelector('.chip:last-of-type button')?.click();
    });
    input.addEventListener('blur', () => { if (input.value.trim()) { createChip(container, input.value); input.value = ''; markDirty(); } });
  }
  document.querySelectorAll('[data-chip-input]').forEach(setupChipInput);

  function renumberRepeater(repeater) {
    const key = repeater.dataset.repeater;
    if (key === 'highlights') return;
    Array.from(repeater.querySelectorAll('[data-repeater-list] > *')).forEach((row, index) => {
      row.querySelectorAll('[name]').forEach(field => field.name = field.name.replace(new RegExp(key + '\\[(?:__INDEX__|\\d+)\\]'), key + '[' + index + ']'));
    });
  }

  function wireRepeaters(root) {
    root.querySelectorAll('[data-repeater]').forEach(repeater => {
      if (repeater.dataset.ready) return;
      repeater.dataset.ready = '1';
      const list = repeater.querySelector('[data-repeater-list]');
      repeater.querySelector('[data-add-row]')?.addEventListener('click', () => {
        const index = list.children.length;
        list.insertAdjacentHTML('beforeend', repeater.querySelector('template').innerHTML.replaceAll('__INDEX__', index));
        renumberRepeater(repeater); markDirty(); list.lastElementChild.querySelector('input,select,textarea')?.focus();
      });
      list.addEventListener('click', event => {
        const row = event.target.closest(':scope > *, [data-repeater-list] > *');
        if (!row || !list.contains(row)) return;
        if (event.target.closest('[data-remove-row]')) { row.remove(); renumberRepeater(repeater); markDirty(); }
        if (event.target.closest('[data-move-up]') && row.previousElementSibling) { list.insertBefore(row, row.previousElementSibling); renumberRepeater(repeater); markDirty(); }
        if (event.target.closest('[data-duplicate]')) { const copy = row.cloneNode(true); copy.querySelectorAll('.field-error').forEach(error => error.remove()); row.after(copy); renumberRepeater(repeater); markDirty(); }
      });
    });
  }
  wireRepeaters(document);

  let roomCounter = document.querySelectorAll('[data-room-card]').length;
  const roomList = document.querySelector('[data-room-list]');
  function renumberRooms() {
    Array.from(roomList?.children || []).forEach((room, index) => {
      room.querySelectorAll('[name], [data-name]').forEach(field => {
        const attr = field.hasAttribute('name') ? 'name' : 'data-name';
        field.setAttribute(attr, field.getAttribute(attr).replace(/rooms\[(?:__INDEX__|\d+)\]/g, 'rooms[' + index + ']').replace(/room_files\[(?:__INDEX__|\d+)\]/g, 'room_files[' + index + ']'));
      });
    });
    roomCounter = roomList?.children.length || 0;
    document.querySelector('[data-room-empty]')?.classList.toggle('d-none', roomCounter > 0);
  }
  function addRoom() {
    const template = document.getElementById('roomTemplate');
    roomList.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', roomCounter++));
    const room = roomList.lastElementChild;
    room.querySelectorAll('[data-chip-input]').forEach(setupChipInput);
    setupImageInputs(room);
    renumberRooms(); markDirty(); room.querySelector('input[name*="room_name"]')?.focus(); room.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }
  document.querySelectorAll('[data-add-room]').forEach(button => button.addEventListener('click', addRoom));
  roomList?.addEventListener('click', event => {
    const room = event.target.closest('[data-room-card]'); if (!room) return;
    if (event.target.closest('[data-room-toggle]')) { room.classList.toggle('is-open'); room.querySelector('[data-room-toggle]').setAttribute('aria-expanded', String(room.classList.contains('is-open'))); }
    if (event.target.closest('[data-remove-room]') && confirm('Delete this room when the hotel is saved?')) { room.remove(); renumberRooms(); markDirty(); }
    if (event.target.closest('[data-move-room-up]') && room.previousElementSibling) { roomList.insertBefore(room, room.previousElementSibling); renumberRooms(); markDirty(); }
    if (event.target.closest('[data-duplicate-room]')) {
      const copy = room.cloneNode(true); copy.querySelectorAll('input[name$="[id]"]').forEach(input => input.remove()); copy.querySelectorAll('input[type=file]').forEach(input => input.value = ''); room.after(copy); copy.querySelectorAll('[data-chip-input]').forEach(container => { delete container.dataset.ready; setupChipInput(container); }); renumberRooms(); markDirty();
    }
    if (event.target.closest('[data-add-detail]')) {
      const details = room.querySelector('[data-room-details]'); const ri = Array.from(roomList.children).indexOf(room); const di = details.children.length;
      details.insertAdjacentHTML('beforeend', '<div class="inline-repeat"><i class="fas fa-grip-vertical"></i><input class="form-control" name="rooms['+ri+'][details]['+di+'][label]" placeholder="Label"><input class="form-control" name="rooms['+ri+'][details]['+di+'][value]" placeholder="Value"><button type="button" data-remove-detail><i class="far fa-trash-alt"></i></button></div>'); markDirty();
    }
    if (event.target.closest('[data-remove-detail]')) { event.target.closest('.inline-repeat').remove(); renumberRooms(); markDirty(); }
  });
  roomList?.addEventListener('input', event => { const room = event.target.closest('[data-room-card]'); if (room && event.target.name?.includes('[room_name]')) room.querySelector('[data-room-title]').textContent = event.target.value || 'Untitled room'; });
  document.querySelector('[data-collapse-rooms]')?.addEventListener('click', () => document.querySelectorAll('[data-room-card]').forEach(room => room.classList.remove('is-open')));
  document.querySelector('[data-room-search]')?.addEventListener('input', filterRooms);
  document.querySelector('[data-room-filter]')?.addEventListener('change', filterRooms);
  function filterRooms() {
    const query = document.querySelector('[data-room-search]').value.toLowerCase(); const status = document.querySelector('[data-room-filter]').value;
    document.querySelectorAll('[data-room-card]').forEach(room => { const matchesText = room.textContent.toLowerCase().includes(query); const active = !!room.querySelector('input[name$="[is_active]"]')?.checked; room.hidden = !matchesText || (status === 'active' && !active) || (status === 'inactive' && active); });
  }

  function setupImageInputs(root) {
    root.querySelectorAll('[data-image-input]').forEach(input => {
      if (input.dataset.ready) return; input.dataset.ready = '1';
      const zone = input.closest('.upload-zone, .mini-dropzone');
      if (zone) ['dragenter','dragover','dragleave','drop'].forEach(type => zone.addEventListener(type, event => { event.preventDefault(); zone.classList.toggle('is-dragging', type === 'dragenter' || type === 'dragover'); }));
      input.addEventListener('change', () => previewFiles(input));
    });
  }
  setupImageInputs(document);
  function previewFiles(input) {
    const files = Array.from(input.files || []); if (!files.length) return;
    if (!files.every(file => ['image/jpeg','image/png','image/webp'].includes(file.type) && file.size <= 8388608)) { input.value = ''; alert('Choose JPG, PNG, or WEBP images no larger than 8 MB.'); return; }
    if (input.name === 'gallery_files[]') {
      const grid = document.querySelector('[data-gallery-grid]'); grid.querySelectorAll('.gallery-item.is-new').forEach(card => card.remove());
      files.forEach(file => { const url = URL.createObjectURL(file); objectUrls.add(url); const card = document.createElement('article'); card.className = 'gallery-item is-new'; card.innerHTML = '<img alt="Selected preview"><div class="gallery-item__body"><span class="image-state">Ready to upload</span><label>File<span class="form-control">'+escapeHtml(file.name)+' · '+formatBytes(file.size)+'</span></label></div>'; card.querySelector('img').src = url; grid.appendChild(card); });
    } else {
      const url = URL.createObjectURL(files[0]); objectUrls.add(url); const zone = input.closest('.upload-zone, .mini-dropzone'); if (zone) { zone.style.backgroundImage = 'linear-gradient(rgba(255,255,255,.78),rgba(255,255,255,.78)),url("'+url+'")'; zone.style.backgroundSize = 'cover'; }
    }
    markDirty(); sectionProgress();
  }
  function formatBytes(bytes) { return bytes < 1048576 ? Math.round(bytes/1024)+' KB' : (bytes/1048576).toFixed(1)+' MB'; }
  function escapeHtml(value) { const div=document.createElement('div'); div.textContent=value; return div.innerHTML; }
  document.querySelector('[data-remove-cover]')?.addEventListener('click', event => { document.querySelector('[data-existing-cover]').value=''; event.target.closest('[data-cover-preview]').remove(); markDirty(); sectionProgress(); });
  document.querySelector('[data-gallery-grid]')?.addEventListener('click', event => {
    const card = event.target.closest('.gallery-item'); if (!card) return;
    if (event.target.closest('[data-remove-gallery]')) { card.remove(); markDirty(); }
    if (event.target.closest('[data-gallery-up]') && card.previousElementSibling) { card.parentElement.insertBefore(card, card.previousElementSibling); markDirty(); }
    if (event.target.closest('[data-set-cover]')) { const path=card.querySelector('input[name="existing_gallery_images[]"]')?.value; if(path){document.querySelector('[data-existing-cover]').value=path; markDirty();} }
  });

  let map, previewMap, pickerMarker, previewMarker, pendingPoint, pendingPlaceLabel = '';
  const mapModal = document.getElementById('mapPicker');
  function currentPoint() { return { lat: parseFloat(form.latitude.value) || 7.8731, lng: parseFloat(form.longitude.value) || 80.7718 }; }
  function setPickerPoint(lat, lng) { pendingPoint={lat,lng}; if(pickerMarker) pickerMarker.setLatLng([lat,lng]); else { pickerMarker=L.marker([lat,lng],{draggable:true}).addTo(map); pickerMarker.on('dragend',()=>{const p=pickerMarker.getLatLng();setPickerPoint(p.lat,p.lng);}); } map.setView([lat,lng],Math.max(map.getZoom(),12)); mapModal.querySelector('[data-modal-coordinates]').textContent=lat.toFixed(7)+', '+lng.toFixed(7); }
  function openMap() { mapModal.classList.add('is-open'); mapModal.setAttribute('aria-hidden','false'); document.body.style.overflow='hidden'; const p=currentPoint(); setTimeout(()=>{ if(!map){map=L.map('mapPickerCanvas').setView([p.lat,p.lng],8);L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'&copy; OpenStreetMap contributors'}).addTo(map);map.on('click',e=>setPickerPoint(e.latlng.lat,e.latlng.lng));} map.invalidateSize();setPickerPoint(p.lat,p.lng);},40); mapModal.querySelector('[data-map-search]')?.focus(); }
  function closeMap(){mapModal.classList.remove('is-open');mapModal.setAttribute('aria-hidden','true');document.body.style.overflow='';pendingPoint=null;pendingPlaceLabel='';}
  document.querySelector('[data-open-map]')?.addEventListener('click',openMap); mapModal.querySelectorAll('[data-close-map]').forEach(button=>button.addEventListener('click',closeMap));
  mapModal.addEventListener('click',event=>{if(event.target===mapModal)closeMap();});
  mapModal.querySelector('[data-map-search-button]')?.addEventListener('click',async()=>{const q=mapModal.querySelector('[data-map-search]').value.trim();if(!q)return;try{const response=await fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&countrycodes=lk&q='+encodeURIComponent(q));const rows=await response.json();if(rows[0]){pendingPlaceLabel=rows[0].display_name||q;setPickerPoint(parseFloat(rows[0].lat),parseFloat(rows[0].lon));mapModal.querySelector('[data-modal-coordinates]').textContent=pendingPlaceLabel;}}catch(_){alert('Location search is temporarily unavailable. You can still click the map.');}});
  mapModal.querySelector('[data-current-location]')?.addEventListener('click',()=>navigator.geolocation?.getCurrentPosition(position=>setPickerPoint(position.coords.latitude,position.coords.longitude),()=>alert('Your current location could not be read.')));
  mapModal.querySelector('[data-confirm-map]')?.addEventListener('click',async event=>{
    if(!pendingPoint)return;
    const button=event.currentTarget, original=button.innerHTML, point={lat:pendingPoint.lat,lng:pendingPoint.lng}, searchedLabel=pendingPlaceLabel;
    button.disabled=true;button.innerHTML='<i class="fas fa-spinner fa-spin"></i> Saving place…';
    form.latitude.value=point.lat.toFixed(7);form.longitude.value=point.lng.toFixed(7);
    if(searchedLabel&&!form.location_name.value)form.location_name.value=searchedLabel.split(',')[0];
    updatePreviewMap();markDirty();sectionProgress();
    const preview=document.querySelector('[data-map-preview]');preview?.classList.add('is-saved');setTimeout(()=>preview?.classList.remove('is-saved'),2200);
    button.disabled=false;button.innerHTML=original;closeMap();
    const controller=new AbortController(), timeout=setTimeout(()=>controller.abort(),5000);
    try{
      const response=await fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat='+point.lat+'&lon='+point.lng,{signal:controller.signal});
      const row=await response.json(), address=row.address||{};
      const placeName=row.name||address.hotel||address.resort||address.attraction||address.tourism||address.village||address.town||address.city||address.county||(row.display_name||searchedLabel).split(',')[0];
      if(placeName)form.location_name.value=placeName;if(row.display_name)form.address.value=row.display_name;
      form.city.value=address.city||address.town||address.village||address.county||form.city.value;form.country.value=address.country||form.country.value;
      updatePreviewMap();markDirty();sectionProgress();
    }catch(_){if(searchedLabel&&!form.address.value)form.address.value=searchedLabel;}finally{clearTimeout(timeout);}
  });
  function updatePreviewMap(){if(typeof L==='undefined')return;const p=currentPoint();if(!previewMap){previewMap=L.map('locationPreviewMap',{zoomControl:false,attributionControl:false,dragging:false,scrollWheelZoom:false}).setView([p.lat,p.lng],11);L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(previewMap);}previewMap.setView([p.lat,p.lng],11);if(previewMarker)previewMarker.setLatLng([p.lat,p.lng]);else previewMarker=L.marker([p.lat,p.lng]).addTo(previewMap);document.querySelector('[data-map-coordinates]').textContent=p.lat.toFixed(7)+', '+p.lng.toFixed(7);document.querySelector('[data-map-label]').textContent=form.location_name.value||'Selected hotel location';setTimeout(()=>previewMap?.invalidateSize(),0);}
  if (typeof L !== 'undefined') updatePreviewMap();

  document.querySelectorAll('[data-counter]').forEach(input=>{const update=()=>input.parentElement.querySelector('[data-count]').textContent=input.value.length+' / '+input.maxLength;input.addEventListener('input',update);update();});
  document.querySelectorAll('[data-format]').forEach(button=>button.addEventListener('click',()=>{const textarea=document.getElementById('fullDescription');const start=textarea.selectionStart,end=textarea.selectionEnd,selected=textarea.value.slice(start,end);const formats={bold:['<strong>','</strong>'],italic:['<em>','</em>'],insertUnorderedList:['<ul>\n<li>','</li>\n</ul>'],insertOrderedList:['<ol>\n<li>','</li>\n</ol>']};const pair=formats[button.dataset.format];textarea.setRangeText(pair[0]+selected+pair[1],start,end,'select');textarea.focus();markDirty();}));
  document.querySelectorAll('.rich-toolbar').forEach(toolbar=>{const link=document.createElement('button');link.type='button';link.setAttribute('aria-label','Add link');link.innerHTML='<i class="fas fa-link"></i>';link.addEventListener('click',()=>{const textarea=document.getElementById('fullDescription');const url=prompt('Enter the full link URL (https://…)');if(!/^https?:\/\//i.test(url||''))return;const start=textarea.selectionStart,end=textarea.selectionEnd,text=textarea.value.slice(start,end)||'Link text';textarea.setRangeText('<a href="'+url.replace(/"/g,'&quot;')+'">'+text+'</a>',start,end,'select');textarea.focus();markDirty();});toolbar.appendChild(link);});
  document.querySelector('[data-open-url]')?.addEventListener('click',()=>{
    const input=form.website_url;
    let value=input.value.trim();
    if(!value){input.focus();return;}
    if(!/^[a-z][a-z0-9+.-]*:/i.test(value)) value='https://'+value.replace(/^\/+/,'');
    try{
      const url=new URL(value);
      if(!['http:','https:'].includes(url.protocol)) throw new Error('Unsafe URL scheme');
      window.open(url.href,'_blank','noopener,noreferrer');
    }catch(error){
      input.setCustomValidity('Enter a valid website address using http:// or https://.');
      input.reportValidity();
      input.addEventListener('input',()=>input.setCustomValidity(''),{once:true});
      input.focus();
    }
  });
  document.querySelector('[data-delete-hotel]')?.addEventListener('click',()=>{if(confirm('Delete this hotel and all of its rooms? This cannot be undone.'))document.getElementById('deleteHotelForm').submit();});

  form.addEventListener('input',()=>{markDirty();sectionProgress();}); form.addEventListener('change',()=>{markDirty();sectionProgress();});
  form.addEventListener('submit', event => {
    renumberRooms(); document.querySelectorAll('[data-repeater]').forEach(renumberRepeater);
    if (!form.checkValidity()) { event.preventDefault(); const invalid=form.querySelector(':invalid'); const section=invalid?.closest('[data-section]'); if(section)activateSection(section.dataset.section,true); invalid?.focus(); form.classList.add('was-validated'); sectionProgress(); return; }
    if (submitting) { event.preventDefault(); return; }
    submitting=true;dirty=false;document.querySelectorAll('button[type="submit"][form="hotelEditor"]').forEach(button=>{button.disabled=true;button.dataset.original=button.innerHTML;button.innerHTML='<i class="fas fa-spinner fa-spin"></i> Saving';});
  });
  window.addEventListener('beforeunload',event=>{if(dirty&&!submitting){event.preventDefault();event.returnValue='';}});
  window.addEventListener('unload',()=>objectUrls.forEach(url=>URL.revokeObjectURL(url)));
  document.addEventListener('keydown',event=>{if(event.key==='Escape'&&mapModal.classList.contains('is-open'))closeMap();});
  document.querySelector('[data-validation-summary]')?.focus();
  sectionProgress();
})();
