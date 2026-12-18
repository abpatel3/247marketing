import {
    ClassicEditor,
    Essentials,
    Paragraph,
    Heading,
    Bold,
    Italic,
    Underline,
    Link,
    List,
    BlockQuote,
    Code,
    CodeBlock,
    SourceEditing,
    Image,
    ImageToolbar,
    ImageCaption,
    ImageStyle,
    ImageUpload,
    SimpleUploadAdapter,
    Table,
    TableToolbar,
    HorizontalLine,
    Undo,
} from 'ckeditor5';
import 'ckeditor5/ckeditor5.css';

const initAdminCkEditor = () => {
    const target = document.getElementById('post-content-editor');
    if (!target) return;

    const uploadUrl = target.dataset.uploadUrl;
    const csrfToken = target.dataset.csrf;

    ClassicEditor.create(target, {
        licenseKey: 'GPL',
        plugins: [
            Essentials,
            Paragraph,
            Heading,
            Bold,
            Italic,
            Underline,
            Link,
            List,
            BlockQuote,
            Code,
            CodeBlock,
            SourceEditing,
            Image,
            ImageToolbar,
            ImageCaption,
            ImageStyle,
            ImageUpload,
            SimpleUploadAdapter,
            Table,
            TableToolbar,
            HorizontalLine,
            Undo,
        ],
        toolbar: {
            items: [
                'sourceEditing',
                '|',
                'heading',
                '|',
                'bold',
                'italic',
                'underline',
                'link',
                '|',
                'bulletedList',
                'numberedList',
                'blockQuote',
                '|',
                'insertImage',
                'insertTable',
                'code',
                'codeBlock',
                'horizontalLine',
                '|',
                'undo',
                'redo',
            ],
            shouldNotGroupWhenFull: true,
        },
        heading: {
            options: [
                { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                { model: 'heading2', view: 'h2', title: 'Heading 2 (TOC)', class: 'ck-heading_heading2' },
                { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
            ],
        },
        image: {
            toolbar: [
                'imageStyle:inline',
                'imageStyle:block',
                'imageStyle:side',
                '|',
                'toggleImageCaption',
                'imageTextAlternative',
            ],
        },
        table: {
            contentToolbar: ['tableColumn', 'tableRow', 'mergeTableCells'],
        },
        simpleUpload: {
            uploadUrl,
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                Accept: 'application/json',
            },
        },
    })
        .then((editor) => {
            const form = target.closest('form');
            form?.addEventListener('submit', () => {
                target.value = editor.getData();
            });
        })
        .catch((error) => {
            console.error('CKEditor 5 initialization failed:', error);
        });
};

document.addEventListener('DOMContentLoaded', initAdminCkEditor);
