document.addEventListener('DOMContentLoaded', function() {
    var editor = CodeMirror.fromTextArea(document.getElementById('csu_snippet_code'), {
        mode: 'application/x-httpd-php',  // Default mode
        lineNumbers: true,
        tabSize: 2,
        theme: 'default',
        // htmlMode: false,  // Ensure htmlMode is set to false for PHP code
        // entities: false   // Ensure entities are not auto-converted
    });

    // Function to update the mode and placeholder
    function updateEditor(mode, placeholder) {
        editor.setOption('mode', mode);
        updatePlaceholder(placeholder);
        updateVisibleSections(mode);  // Update visible sections based on mode
    }

    // Function to update the placeholder
    function updatePlaceholder(placeholder) {
        var styleElement = document.getElementById('codemirror-placeholder-style');
        if (!styleElement) {
            styleElement = document.createElement('style');
            styleElement.id = 'codemirror-placeholder-style';
            document.head.appendChild(styleElement);
        }
        styleElement.innerHTML = `
            .CodeMirror-empty .CodeMirror-sizer::before {
                content: "${placeholder}";
                padding-bottom: 5px;
                color: #bbb;
                display: block;
                margin-left: 2px;
            }
        `;
        checkIfEmpty();
    }

    // Function to check if editor is empty
    function checkIfEmpty() {
        var content = editor.getValue();
        if (!content) {
            editor.getWrapperElement().classList.add('CodeMirror-empty');
        } else {
            editor.getWrapperElement().classList.remove('CodeMirror-empty');
        }
    }

    // Function to update visible sections based on mode
    function updateVisibleSections(mode) {
        // Hide all sections initially
        document.querySelectorAll('.csu-snippet-scope').forEach(function(section) {
            section.style.display = 'none';
        });
        document.querySelectorAll('.csu-snippet-priority').forEach(function(priority) {
            priority.style.display = 'none';
        });

        // Show sections based on selected mode
        switch (mode) {
            case 'application/x-httpd-php':
                document.querySelector('.php-scope-list').style.display = 'block';
                document.querySelector('.csu-snippet-priority').style.display = 'block';
                break;
            case 'text/html':
                document.querySelector('.html-scope-list').style.display = 'block';
                break;
            case 'text/css':
                document.querySelector('.css-scope-list').style.display = 'block';
                break;
            case 'javascript':
                document.querySelector('.js-scope-list').style.display = 'block';
                break;
        }
    }

    // Event listener for tab clicks
    document.querySelectorAll('.nav-tabs a').forEach(function(tab) {
        tab.addEventListener('click', function(event) {
            event.preventDefault();

            // Remove 'active' class from all tabs
            document.querySelectorAll('.nav-tabs li').forEach(function(li) {
                li.classList.remove('active');
            });

            // Add 'active' class to the clicked tab
            this.parentElement.classList.add('active');

            // Get mode and placeholder from data attributes
            var mode = this.getAttribute('data-mode');
            var placeholder = this.getAttribute('data-placeholder');

            // Update CodeMirror with the new mode and placeholder
            updateEditor(mode, placeholder);
            
                // add current mode to hidden input field;
                function getCurrentMode() {
                var currentMode = editor.getOption('mode');
                // console.log('Current mode:', currentMode);

                switch (currentMode) {
                    case 'application/x-httpd-php':
                        mode_value = 'php';
                        break;
                    case 'text/html':
                        mode_value = 'text/html';
                        break;
                    case 'text/css':
                        mode_value = 'text/css';
                        break;
                    case 'javascript':
                        mode_value = 'javascript';
                        break;
                }

                // if(currentMode === 'application/x-httpd-php'){
                //     mode_value = 'php';
                // }

            csu_mode_input = document.getElementById('csu_snippet_mode');
                // Update the mode input value
                csu_mode_input.value = mode_value;
                return mode_value;
            }
            getCurrentMode();

        });
    });

    // Initial call to set placeholder and visible sections
    var initialTab = document.querySelector('.nav-tabs li.active a');
    var initialMode = initialTab.getAttribute('data-mode');
    var initialPlaceholder = initialTab.getAttribute('data-placeholder');
    updateEditor(initialMode, initialPlaceholder);

    // Add event listener to update placeholder on changes
    editor.on('change', checkIfEmpty);
});
