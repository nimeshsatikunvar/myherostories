        <div class="rtff-container rtff-p-6 rtff-bg-white rtff-rounded-lg rtff-shadow">
            <h2 class="rtff-text-2xl rtff-font-bold rtff-text-center rtff-mb-6">Resume Analyzer</h2>

            <div id="rtff-form-container">
                <div id="rtff-dropzone" class="rtff-mt-2 rtff-flex rtff-justify-center rtff-px-6 rtff-pt-5 rtff-pb-6 rtff-border-2 rtff-border-gray-300 rtff-border-dashed rtff-rounded-lg rtff-cursor-pointer rtff-hover-bg-gray-50">
                    <div id="rtff-dropzone-content" class="rtff-space-y-1 rtff-text-center">
                        <svg class="rtff-mx-auto rtff-h-12 rtff-w-12 rtff-text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="rtff-text-sm rtff-text-gray-600">
                            <label for="rtff-resume-file" class="rtff-relative rtff-cursor-pointer rtff-bg-white rtff-rounded-md rtff-font-medium rtff-text-blue-600 rtff-hover-text-blue-500 rtff-focus-within-outline-none rtff-focus-within-ring-2 rtff-focus-within-ring-offset-2 rtff-focus-within-ring-blue-500">
                                <span>Upload a file</span>
                                <input id="rtff-resume-file" name="resume_file" type="file" class="rtff-sr-only" accept=".pdf">
                            </label>
                            <p class="rtff-pl-1">or drag and drop</p>
                        </div>
                        <p class="rtff-text-xs rtff-text-gray-500">PDF up to 10MB</p>
                    </div>

                    <div id="rtff-loading" class="rtff-hidden rtff-text-center rtff-w-full">
                        <svg class="rtff-animate-spin rtff-h-8 rtff-w-8 rtff-text-blue-600 rtff-mx-auto rtff-mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="rtff-opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="rtff-opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="rtff-text-gray-500">Processing resume...</p>
                    </div>
                </div>
            </div>

            <div id="rtff-results" class="rtff-hidden rtff-mt-6">
                <div class="rtff-text-center rtff-mb-6">
                    <div class="rtff-progress-circle">
                        <svg viewBox="0 0 100 100">
                            <circle class="rtff-progress-bg" cx="50" cy="50" r="45"></circle>
                            <circle id="rtff-progress-bar" class="rtff-progress-bar" cx="50" cy="50" r="45"></circle>
                        </svg>
                        <div id="rtff-score-text" class="rtff-score-text">0</div>
                    </div>
                    <p class="rtff-text-gray-500 rtff-mt-2">Resume Score</p>
                </div>

                <div class="rtff-results-grid">
                    <div class="rtff-p-4 rtff-bg-blue-50 rtff-rounded-lg">
                        <h3 class="rtff-font-bold rtff-mb-2">Contact Info</h3>
                        <p class="rtff-text-sm">Name: <span id="rtff-res-name" class="rtff-font-medium"></span></p>
                        <p class="rtff-text-sm">Email: <span id="rtff-res-email" class="rtff-font-medium"></span></p>
                        <p class="rtff-text-sm">Phone: <span id="rtff-res-phone" class="rtff-font-medium"></span></p>
                        <p class="rtff-text-sm">LinkedIn: <span id="rtff-res-linkedin" class="rtff-font-medium"></span></p>
                    </div>

                    <div class="rtff-p-4 rtff-bg-blue-50 rtff-rounded-lg">
                        <h3 class="rtff-font-bold rtff-mb-2">Analysis</h3>
                        <p class="rtff-text-sm">Experience: <span id="rtff-sec-exp"></span></p>
                        <p class="rtff-text-sm">Education: <span id="rtff-sec-edu"></span></p>
                        <p class="rtff-text-sm">Skills Section: <span id="rtff-sec-skills"></span></p>
                        <p class="rtff-text-sm">Action Verbs: <span id="rtff-verb-count" class="rtff-font-bold">0</span></p>
                    </div>
                </div>

                <div class="rtff-text-center rtff-mt-6">
                    <button onclick="location.reload()" class="rtff-btn">Scan Another</button>
                </div>
            </div>
        </div>
