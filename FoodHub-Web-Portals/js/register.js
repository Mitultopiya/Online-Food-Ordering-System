lucide.createIcons();

const panImageInput = document.getElementById('pan_image');
const fileNameDisplay = document.getElementById('fileName');

panImageInput.addEventListener('change', function () {
    if (this.files.length > 0) {
        fileNameDisplay.textContent = `Selected file: ${this.files[0].name}`;
    } else {
        fileNameDisplay.textContent = '';
    }
});