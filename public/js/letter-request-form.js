function initLetterForm() {
    const form = document.getElementById('letterForm');
    if (!form || form.dataset.initialized) return;
    form.dataset.initialized = 'true';

    let currentStep = 1;
    const formSteps = document.querySelectorAll('.form-step');
    const stepperNodes = document.querySelectorAll('.stepper-node');
    const nextBtn = document.getElementById('nextBtn');
    const backBtn = document.getElementById('backBtn');
    const submitBtn = document.getElementById('submitBtn');
    const letterTypeSelect = document.getElementById('letter_type_id');

    function updateStepper() {
        stepperNodes.forEach((node, index) => {
            const step = index + 1;
            node.classList.remove('active', 'completed');
            if (step < currentStep) {
                node.classList.add('completed');
            } else if (step === currentStep) {
                node.classList.add('active');
            }
        });
    }

    function showStep(step) {
        formSteps.forEach(s => {
            if (parseInt(s.dataset.step) === step) {
                s.style.display = 'block';
                s.classList.add('active');
            } else {
                s.style.display = 'none';
                s.classList.remove('active');
            }
        });

        updateStepper();
        window.dispatchEvent(new CustomEvent('stepChanged', { detail: { step: step } }));

        if (step === 1) {
            backBtn.style.display = 'none';
            nextBtn.style.display = 'inline-flex';
            submitBtn.style.display = 'none';
        } else if (step === formSteps.length) {
            backBtn.style.display = 'inline-flex';
            nextBtn.style.display = 'none';
            submitBtn.style.display = 'inline-flex';
        } else {
            backBtn.style.display = 'inline-flex';
            nextBtn.style.display = 'inline-flex';
            submitBtn.style.display = 'none';
        }
    }

    function validateStep(step) {
        if (step === 1) {
            const subjectType = document.querySelector('input[name="subject_type"]:checked');
            if (!subjectType) return false;

            if (subjectType.value === 'family_member') {
                const familyId = document.getElementById('subject_id').value;
                if (!familyId) {
                    alert('Silakan pilih anggota keluarga terlebih dahulu.');
                    return false;
                }
            }
            return true;
        }

        if (step === 2) {
            if (!letterTypeSelect || !letterTypeSelect.value) {
                alert('Silakan pilih jenis surat terlebih dahulu.');
                return false;
            }
            return true;
        }

        return true;
    }

    let isSubmitting = false;
    form.addEventListener('submit', function (e) {
        const requiredInputs = formSteps[2].querySelectorAll('[required]');
        let valid = true;
        requiredInputs.forEach(input => {
            if (!input.value) {
                input.classList.add('is-invalid');
                valid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });

        if (!valid) {
            e.preventDefault();
            alert('Mohon lengkapi semua data yang wajib diisi.');
            return false;
        }

        if (isSubmitting) {
            e.preventDefault();
            return false;
        }

        isSubmitting = true;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Memproses...';
    });

    if (nextBtn) {
        nextBtn.addEventListener('click', function () {
            if (validateStep(currentStep)) {
                if (currentStep < formSteps.length) {
                    currentStep++;
                    showStep(currentStep);
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            }
        });
    }

    if (backBtn) {
        backBtn.addEventListener('click', function () {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        });
    }

    if (letterTypeSelect) {
        letterTypeSelect.addEventListener('change', function () {
            const container = document.getElementById('dynamicFields');
            const selectedOption = letterTypeSelect.options[letterTypeSelect.selectedIndex];

            container.innerHTML = '';
            if (!selectedOption.value) return;

            const fields = JSON.parse(selectedOption.dataset.fields || '{}');
            const fieldKeys = Object.keys(fields);
            const isSuratKelahiran = fieldKeys.some(k => k.includes('nama_ayah')) &&
                fieldKeys.some(k => k.includes('nama_ibu')) &&
                fieldKeys.some(k => k.includes('nama_anak') || k.includes('anak'));

            if (isSuratKelahiran) {
                const dataBayi = {}, dataAyah = {}, dataIbu = {};
                Object.entries(fields).forEach(([fieldName, fieldType]) => {
                    const keyLower = fieldName.toLowerCase();
                    if (keyLower.includes('ayah')) dataAyah[fieldName] = fieldType;
                    else if (keyLower.includes('ibu')) dataIbu[fieldName] = fieldType;
                    else dataBayi[fieldName] = fieldType;
                });

                const accordionId = 'birthDataAccordion';
                const accordionDiv = document.createElement('div');
                accordionDiv.className = 'accordion col-12';
                accordionDiv.id = accordionId;

                if (Object.keys(dataBayi).length > 0) accordionDiv.appendChild(createAccordionCard('Bayi', dataBayi, accordionId, 'baby', 'primary', true));
                if (Object.keys(dataAyah).length > 0) accordionDiv.appendChild(createAccordionCard('Ayah', dataAyah, accordionId, 'male', 'info', false));
                if (Object.keys(dataIbu).length > 0) accordionDiv.appendChild(createAccordionCard('Ibu', dataIbu, accordionId, 'female', 'danger', false));
                container.appendChild(accordionDiv);
            } else {
                Object.entries(fields).forEach(([fieldName, fieldType]) => {
                    container.appendChild(createFieldCol(fieldName, fieldType));
                });
                const letterName = selectedOption.text.toLowerCase();
                if (letterName.includes('kehilangan')) setTimeout(autoFillKehilangan, 100);
            }
        });
    }

    function autoFillKehilangan() {
        const subjectType = document.querySelector('input[name="subject_type"]:checked')?.value;
        let subjectData = null;

        if (subjectType === 'self' && window.userData) subjectData = window.userData.biodata;
        else if (subjectType === 'family_member') {
            const subjectId = document.getElementById('subject_id')?.value;
            if (subjectId && window.familyMembersData) {
                subjectData = window.familyMembersData.find(m => m.id == subjectId);
            }
        }

        if (subjectData) {
            const agamaInput = document.getElementById('form_data_agama');
            if (agamaInput && subjectData.religion) agamaInput.value = subjectData.religion;

            const pekerjaanInput = document.getElementById('form_data_pekerjaan');
            if (pekerjaanInput && subjectData.job) pekerjaanInput.value = subjectData.job;
        }
    }

    function createAccordionCard(title, fieldsData, parentId, icon, color, isOpen) {
        const itemDiv = document.createElement('div');
        itemDiv.className = 'accordion-item border-0 mb-3 shadow-sm rounded-4 overflow-hidden';
        const headerId = `heading${title}`;
        const collapseId = `collapse${title}`;

        itemDiv.innerHTML = `
            <h2 class="accordion-header" id="${headerId}">
                <button class="accordion-button ${isOpen ? '' : 'collapsed'} bg-light fw-bold" type="button" 
                        data-bs-toggle="collapse" data-bs-target="#${collapseId}">
                    <i class="fas fa-${icon} text-${color} me-3"></i>Data ${title}
                </button>
            </h2>
            <div id="${collapseId}" class="accordion-collapse collapse ${isOpen ? 'show' : ''}" data-bs-parent="#${parentId}">
                <div class="accordion-body bg-white">
                    <div class="row g-3"></div>
                </div>
            </div>
        `;

        const rowDiv = itemDiv.querySelector('.row');
        Object.entries(fieldsData).forEach(([fieldName, fieldType]) => {
            rowDiv.appendChild(createFieldCol(fieldName, fieldType));
        });
        return itemDiv;
    }

    function createFieldCol(fieldName, fieldType) {
        const fieldCol = document.createElement('div');
        fieldCol.className = 'col-md-6 mb-3';
        const label = document.createElement('label');
        label.className = 'form-label';
        label.textContent = formatFieldName(fieldName);
        label.setAttribute('for', `form_data_${fieldName}`);

        let input;
        switch (fieldType) {
            case 'textarea':
                input = document.createElement('textarea');
                input.rows = 3;
                input.className = 'form-control';
                break;
            case 'select':
                input = document.createElement('select');
                input.className = 'form-select';
                const optionsDiv = document.querySelector(`#field-options [data-field="${fieldName}"]`);
                input.innerHTML = optionsDiv ? optionsDiv.innerHTML : '<option value="">-- Pilih --</option>';
                break;
            case 'time':
                input = document.createElement('input');
                input.type = 'time';
                input.className = 'form-control';
                break;
            default:
                input = document.createElement('input');
                input.type = fieldType;
                input.className = 'form-control';
        }

        input.name = `form_data[${fieldName}]`;
        input.id = `form_data_${fieldName}`;
        input.required = true;
        input.placeholder = `Contoh: ${formatFieldName(fieldName)}`;

        fieldCol.appendChild(label);
        fieldCol.appendChild(input);
        return fieldCol;
    }

    function formatFieldName(fieldName) {
        const customNames = {
            'angka': 'Anak Ke', 'huruf': 'Anak Ke (Huruf)', 'nama_anakbaru': 'Nama Anak',
            'jeniskelamin': 'Jenis Kelamin', 'hari_lahir': 'Hari Lahir', 'waktu_lahir': 'Waktu Lahir',
            'tempat_lahir': 'Tempat Lahir', 'tanggal_lahir': 'Tanggal Lahir', 'kampung': 'Nama Kampung'
        };
        return customNames[fieldName.toLowerCase()] || fieldName.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
    }

    const familyRadio = document.getElementById('subject_family');
    const selfRadio = document.getElementById('subject_self');
    const familySelection = document.getElementById('family_member_selection');

    function toggleFamilySelection() {
        if (familySelection) {
            familySelection.style.display = (familyRadio && familyRadio.checked) ? 'block' : 'none';
        }
    }

    if (familyRadio) familyRadio.addEventListener('change', toggleFamilySelection);
    if (selfRadio) selfRadio.addEventListener('change', toggleFamilySelection);

    showStep(currentStep);
    toggleFamilySelection();
}

// Support both standard and Turbo loads
document.addEventListener('DOMContentLoaded', initLetterForm);
document.addEventListener('turbo:load', initLetterForm);

