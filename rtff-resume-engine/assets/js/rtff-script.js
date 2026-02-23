document.addEventListener('DOMContentLoaded', function() {
    const dropzone = document.getElementById('rtff-dropzone');
    const fileInput = document.getElementById('rtff-resume-file');
    const resultsContainer = document.getElementById('rtff-results');
    const formContainer = document.getElementById('rtff-form-container');
    const scoreCircle = document.getElementById('rtff-progress-circle');
    const scoreText = document.getElementById('rtff-score-text');
    const scoreBar = document.getElementById('rtff-progress-bar');

    if (!dropzone || !fileInput) return;

    // Click on dropzone triggers file input
    dropzone.addEventListener('click', () => {
        fileInput.click();
    });

    // Handle file selection via input
    fileInput.addEventListener('change', (e) => {
        if (e.target.files.length > 0) {
            handleFile(e.target.files[0]);
        }
    });

    // Handle drag and drop
    dropzone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropzone.classList.add('rtff-border-blue-500');
        dropzone.classList.add('rtff-bg-blue-50');
    });

    dropzone.addEventListener('dragleave', (e) => {
        e.preventDefault();
        dropzone.classList.remove('rtff-border-blue-500');
        dropzone.classList.remove('rtff-bg-blue-50');
    });

    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.classList.remove('rtff-border-blue-500');
        dropzone.classList.remove('rtff-bg-blue-50');

        if (e.dataTransfer.files.length > 0) {
            handleFile(e.dataTransfer.files[0]);
        }
    });

    function handleFile(file) {
        if (file.type !== 'application/pdf') {
            alert('Please upload a PDF file.');
            return;
        }

        // Show loading state
        document.getElementById('rtff-dropzone-content').classList.add('rtff-hidden');
        document.getElementById('rtff-loading').classList.remove('rtff-hidden');

        const formData = new FormData();
        formData.append('action', 'rtff_process_resume');
        formData.append('resume_file', file);
        formData.append('security', rtff_ajax.nonce);

        fetch(rtff_ajax.ajax_url, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showResults(data.data);
            } else {
                alert('Error: ' + (data.data.message || 'Unknown error'));
                resetDropzone();
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while processing the resume.');
            resetDropzone();
        });
    }

    function showResults(data) {
        formContainer.classList.add('rtff-hidden');
        resultsContainer.classList.remove('rtff-hidden');

        // Update Score
        const score = data.score;
        scoreText.textContent = score;

        // Calculate offset (circumference is ~283)
        const circumference = 2 * Math.PI * 45; // r=45
        const offset = circumference - (score / 100) * circumference;

        // Animate score
        setTimeout(() => {
            scoreBar.style.strokeDashoffset = offset;
        }, 100);

        // Update Details
        document.getElementById('rtff-res-name').textContent = data.name || 'N/A';
        document.getElementById('rtff-res-email').textContent = data.email || 'N/A';
        document.getElementById('rtff-res-phone').textContent = data.phone || 'N/A';
        document.getElementById('rtff-res-linkedin').innerHTML = data.linkedin ? `<a href="${data.linkedin}" target="_blank" class="rtff-text-blue-600">Profile</a>` : 'N/A';

        // Sections
        updateSection('rtff-sec-exp', data.experience);
        updateSection('rtff-sec-edu', data.education);
        updateSection('rtff-sec-skills', data.skills);

        // Verb Count
        document.getElementById('rtff-verb-count').textContent = data.score_details.verb_count;
    }

    function updateSection(id, content) {
        const el = document.getElementById(id);
        if (content && content.length > 0) {
            el.textContent = 'Found';
            el.className = 'rtff-text-green-600 rtff-font-bold';
        } else {
            el.textContent = 'Missing';
            el.className = 'rtff-text-red-500 rtff-font-bold';
        }
    }

    function resetDropzone() {
        document.getElementById('rtff-dropzone-content').classList.remove('rtff-hidden');
        document.getElementById('rtff-loading').classList.add('rtff-hidden');
        fileInput.value = '';
    }
});
