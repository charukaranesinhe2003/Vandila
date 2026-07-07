<style>
/* Google Forms style UI for arrays */
.gform-section { margin-bottom: 25px; background: #fff; padding: 20px; border-radius: 8px; border: 1px solid #e2e8f0; border-left: 4px solid var(--primary-blue); }
.gform-section h4 { margin-top: 0; color: #1e293b; border-bottom: 1px solid #e2e8f0; padding-bottom: 10px; margin-bottom: 15px; font-weight: 600; font-size: 1.1rem;}
.gform-item { display: flex; align-items: center; margin-bottom: 12px; }
.gform-item input { flex: 1; padding: 10px; border: none; border-bottom: 1px solid #cbd5e1; border-radius: 0; font-family: 'Inter'; transition: 0.2s; background: transparent;}
.gform-item input:focus { border-bottom: 2px solid var(--primary-blue); outline: none; background: #f8fafc; }
.gform-item button { background: none; border: none; color: #94a3b8; cursor: pointer; padding: 10px; font-size: 1.1rem; }
.gform-item button:hover { color: #ef4444; }
.add-opt-btn { background: none; border: none; color: var(--primary-blue); cursor: pointer; font-weight: 500; font-size: 0.95rem; padding: 5px 0; display: flex; align-items: center; gap: 8px; margin-top: 10px;}
.add-opt-btn:hover { color: #002255; }
</style>

<div id="formOptionsModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.6); z-index: 1000; justify-content: center; align-items: center;">
    <div style="background: #f1f5f9; border-radius: 12px; width: 90%; max-width: 700px; max-height: 85vh; display: flex; flex-direction: column; overflow: hidden; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">
        
        <div style="padding: 20px; border-bottom: 1px solid var(--border-color); background: white; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; color: #003B95;"><i class="fas fa-list-ul" style="margin-right: 8px;"></i> Edit Tour Preferences Form</h3>
            <button onclick="document.getElementById('formOptionsModal').style.display='none'" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: #64748b;"><i class="fas fa-times"></i></button>
        </div>
        
        <div style="padding: 20px; overflow-y: auto; flex: 1;" id="gform-container">
            <!-- Dynamic sections will be injected here -->
        </div>
        
        <div style="padding: 15px 20px; border-top: 1px solid var(--border-color); background: white; text-align: right; display: flex; justify-content: flex-end; gap: 10px;">
            <button class="btn-blue-sm" style="background: #94a3b8; border: none;" onclick="document.getElementById('formOptionsModal').style.display='none'">Cancel</button>
            <button class="btn-green-sm" onclick="saveFormOptions()"><i class="fas fa-save"></i> Save Changes</button>
        </div>
    </div>
</div>

<script>
const currentOptions = <?php echo json_encode($formOptions); ?>;

// Configuration of what sections to show
const sections = [
    { key: 'tour_categories', title: 'Tour Categories' },
    { key: 'destinations', title: 'Destinations' },
    { key: 'routes', title: 'Routes' },
    { key: 'hotel_categories', title: 'Hotel Categories' },
    { key: 'transports', title: 'Transports' },
    { key: 'activities', title: 'Activities' }
];

function renderFormOptions() {
    const container = document.getElementById('gform-container');
    container.innerHTML = '';
    
    sections.forEach(sec => {
        const items = currentOptions[sec.key] || [];
        
        const sectionDiv = document.createElement('div');
        sectionDiv.className = 'gform-section';
        
        let html = `<h4>${sec.title}</h4>`;
        html += `<div id="list-${sec.key}">`;
        
        items.forEach((val, index) => {
            html += createInputRow(sec.key, val);
        });
        
        html += `</div>`;
        html += `<button class="add-opt-btn" onclick="addOptionRow('${sec.key}')"><i class="far fa-circle"></i> Add option</button>`;
        
        sectionDiv.innerHTML = html;
        container.appendChild(sectionDiv);
    });
}

function createInputRow(key, val) {
    // Escape single quotes for HTML
    const safeVal = val.replace(/'/g, "&#39;").replace(/"/g, "&quot;");
    return `
        <div class="gform-item">
            <i class="fas fa-grip-vertical" style="color: #cbd5e1; margin-right: 15px; cursor: grab;"></i>
            <input type="text" class="input-${key}" value="${safeVal}" placeholder="Option text">
            <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
        </div>
    `;
}

function addOptionRow(key) {
    const list = document.getElementById(`list-${key}`);
    const tempDiv = document.createElement('div');
    tempDiv.innerHTML = createInputRow(key, '');
    list.appendChild(tempDiv.firstElementChild);
    // Focus the new input
    list.lastElementChild.querySelector('input').focus();
}

function openFormOptionsModal() {
    renderFormOptions();
    document.getElementById('formOptionsModal').style.display = 'flex';
}

function saveFormOptions() {
    let newOptions = Object.assign({}, currentOptions);
    
    sections.forEach(sec => {
        const inputs = document.querySelectorAll(`.input-${sec.key}`);
        let arr = [];
        inputs.forEach(inp => {
            const val = inp.value.trim();
            if (val !== '') arr.push(val);
        });
        newOptions[sec.key] = arr;
    });
    
    fetch('api_quote.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            action: 'save_form_options',
            options: newOptions
        })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            if (window.JToursToast) {
                window.JToursToast.show('Form options saved successfully!', 'success');
            } else {
                alert('Form options saved successfully!');
            }
            setTimeout(() => window.location.reload(), 1500);
        } else {
            if (window.JToursToast) {
                window.JToursToast.show('Error saving options.', 'error');
            } else {
                alert('Error saving options.');
            }
        }
    });
}
</script>
