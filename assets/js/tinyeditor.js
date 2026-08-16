const textEditor = document.querySelector('.text-editor')

if(textEditor){
    tinymce.init({
        selector: '.text-editor',
        plugins: 'link lists',
        block_formats: 'Paragraph=p; Header 1=h2; Header 2=h3; Header 3=h4',
        toolbar: 'blocks | bold italic underline strikethrough| numlist bullist | link | undo redo',
        menubar: false
    })
}
