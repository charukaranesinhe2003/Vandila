// assets/js/ai-importer.js
document.addEventListener('DOMContentLoaded', () => {
    
    const elements = {
        btnGenerate: document.getElementById('btn_generate_template'),
        entityType: document.getElementById('entity_type'),
        operation: document.getElementById('operation'),
        recordIdGroup: document.getElementById('record_id_group'),
        recordId: document.getElementById('record_id'),
        stepTemplate: document.getElementById('step-template'),
        templateBox: document.getElementById('generated_template'),
        btnCopy: document.getElementById('btn_copy_template'),
        stepPaste: document.getElementById('step-paste'),
        aiResponse: document.getElementById('ai_response'),
        btnAnalyze: document.getElementById('btn_analyze_response')
    };

    if (!elements.btnGenerate) return; // Not on the right page

    // Toggle Record ID input based on operation
    elements.operation.addEventListener('change', () => {
        if (elements.operation.value === 'update') {
            elements.recordIdGroup.style.display = 'block';
        } else {
            elements.recordIdGroup.style.display = 'none';
        }
    });

    elements.btnGenerate.addEventListener('click', async () => {
        const type = elements.entityType.value;
        const op = elements.operation.value;
        const recId = elements.recordId.value;

        if (!type) return alert('Please select a content type.');
        if (op === 'update' && !recId) return alert('Please provide a record ID to update.');

        elements.btnGenerate.disabled = true;
        elements.btnGenerate.textContent = 'Generating...';

        try {
            const formData = new FormData();
            formData.append('action', 'get_template');
            formData.append('entity_type', type);
            formData.append('operation', op);
            if (op === 'update') formData.append('record_id', recId);

            const res = await fetch('admin_api_ai_import.php', {
                method: 'POST',
                body: formData
            });

            const data = await res.json();
            
            if (!res.ok || !data.success) {
                throw new Error(data.error || 'Unknown error occurred');
            }

            elements.templateBox.value = data.template;
            elements.stepTemplate.style.display = 'block';
            elements.stepPaste.style.display = 'block';

        } catch (e) {
            alert('Error: ' + e.message);
        } finally {
            elements.btnGenerate.disabled = false;
            elements.btnGenerate.textContent = 'Generate Prompt Template';
        }
    });

    elements.btnCopy.addEventListener('click', () => {
        elements.templateBox.select();
        document.execCommand('copy');
        
        const originalText = elements.btnCopy.innerHTML;
        elements.btnCopy.innerHTML = '<i class="fas fa-check"></i> Copied!';
        setTimeout(() => {
            elements.btnCopy.innerHTML = originalText;
        }, 2000);
    });

    elements.btnAnalyze.addEventListener('click', async () => {
        const text = elements.aiResponse.value.trim();
        if (!text) return alert('Please paste the AI response.');

        elements.btnAnalyze.disabled = true;
        elements.btnAnalyze.textContent = 'Parsing & Validating...';

        try {
            const formData = new FormData();
            formData.append('action', 'parse_text');
            formData.append('raw_text', text);

            const res = await fetch('admin_api_ai_import.php', {
                method: 'POST',
                body: formData
            });

            const data = await res.json();
            
            if (!res.ok || !data.success) {
                // If it's a validation error, we might have details
                let errorMsg = data.error || 'Unknown error occurred';
                if (data.details) {
                    errorMsg += '\n\nDetails:\n' + JSON.stringify(data.details, null, 2);
                }
                throw new Error(errorMsg);
            }

            elements.btnAnalyze.textContent = 'Success! Redirecting...';
            
            // Redirect to the real form, populated with draft data
            if (data.redirect_url) {
                window.location.href = data.redirect_url;
            }

        } catch (e) {
            alert('Parsing Error:\n' + e.message);
            elements.btnAnalyze.disabled = false;
            elements.btnAnalyze.textContent = 'Analyze & Preview';
        }
    });

});
