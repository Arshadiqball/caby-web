@extends('admin.templates.layout')
@section('head')
    <link rel="stylesheet" href="{{ asset('admin_assets/assets/css/ckeditor5.css') }}">
@endsection
@section('content')
    <form id="createproduct-form" autocomplete="off" class="needs-validation" novalidate action="{{ route("admin.pages.store", ['identifier'=> $identifier]) }}" method="post">
        @csrf
        <div class="row">

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif
                            <div class="row">

                                    <div class="mb-3">
                                        <label class="form-label" for="ckeditor-classic">Content Here</label>
                                        <textarea name="content" id="ckeditor-classic" rows="10" class="form-control"> {!! old('content', $content) !!}</textarea>
                                        @error('content')
                                        <div style="color: red;">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                            <div class="text-end mb-3">
                                <button type="submit" class="btn btn-primary w-sm" id="submitButton">Submit</button>
                            </div>
                    </div>
                </div>
                <!-- end card -->

            </div>
            <!-- end col -->

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="choices-publish-status-input" class="form-label">Status</label>

                            <select class="form-select" id="choices-publish-status-input" data-choices data-choices-search-false name="status">
                                <option value="1" @if($status==1) selected @endif>Active</option>
                                <option value="0" @if($status==0) selected @endif>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <!-- end card body -->
                </div>
                <!-- end card -->

            </div>
            <!-- end col -->
        </div>
        <!-- end row -->

    </form>
@stop
@section('script')

 <script src="{{ asset('admin_assets/assets/js/ckeditor.js') }}"></script>

 <script>
     CKEDITOR.ClassicEditor.create(document.getElementById("ckeditor-classic"), {
         toolbar: {
             items: [

                 'heading', '|',
                 'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript', 'superscript', 'removeFormat', '|',
                 'bulletedList', 'numberedList', 'todoList', '|',
                 'outdent', 'indent', '|',
                 'undo', 'redo',
                 '-',
                 'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                 'alignment', '|',
                 'link', 'insertImage', 'blockQuote', 'insertTable', 'mediaEmbed', 'codeBlock', 'htmlEmbed', '|',
                 'specialCharacters', 'horizontalLine', 'pageBreak', '|',
                 'textPartLanguage', '|',
                 'sourceEditing'
             ],
             shouldNotGroupWhenFull: true
         },
         // Changing the language of the interface requires loading the language file using the <script> tag.
         // language: 'es',
         list: {
             properties: {
                 styles: true,
                 startIndex: true,
                 reversed: true
             }
         },
         // https://ckeditor.com/docs/ckeditor5/latest/features/headings.html#configuration
         heading: {
             options: [
                 { model: 'paragraph', title: 'Paragraph', class: 'ck-heading_paragraph' },
                 { model: 'heading1', view: 'h1', title: 'Heading 1', class: 'ck-heading_heading1' },
                 { model: 'heading2', view: 'h2', title: 'Heading 2', class: 'ck-heading_heading2' },
                 { model: 'heading3', view: 'h3', title: 'Heading 3', class: 'ck-heading_heading3' },
                 { model: 'heading4', view: 'h4', title: 'Heading 4', class: 'ck-heading_heading4' },
                 { model: 'heading5', view: 'h5', title: 'Heading 5', class: 'ck-heading_heading5' },
                 { model: 'heading6', view: 'h6', title: 'Heading 6', class: 'ck-heading_heading6' }
             ]
         },
         // https://ckeditor.com/docs/ckeditor5/latest/features/editor-placeholder.html#using-the-editor-configuration
         placeholder: 'Add the content here...',
         // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-family-feature
         fontFamily: {
             options: [
                 'default',
                 'Arial, Helvetica, sans-serif',
                 'Courier New, Courier, monospace',
                 'Georgia, serif',
                 'Lucida Sans Unicode, Lucida Grande, sans-serif',
                 'Tahoma, Geneva, sans-serif',
                 'Times New Roman, Times, serif',
                 'Trebuchet MS, Helvetica, sans-serif',
                 'Verdana, Geneva, sans-serif'
             ],
             supportAllValues: true
         },
         // https://ckeditor.com/docs/ckeditor5/latest/features/font.html#configuring-the-font-size-feature
         fontSize: {
             options: [ 10, 12, 14, 'default', 18, 20, 22 ],
             supportAllValues: true
         },
         // Be careful with the setting below. It instructs CKEditor to accept ALL HTML markup.
         // https://ckeditor.com/docs/ckeditor5/latest/features/general-html-support.html#enabling-all-html-features
         htmlSupport: {
             allow: [
                 {
                     name: /.*/,
                     attributes: true,
                     classes: true,
                     styles: true
                 }
             ]
         },
         // Be careful with enabling previews
         // https://ckeditor.com/docs/ckeditor5/latest/features/html-embed.html#content-previews
         htmlEmbed: {
             showPreviews: true
         },
         // https://ckeditor.com/docs/ckeditor5/latest/features/link.html#custom-link-attributes-decorators
         link: {
             decorators: {
                 addTargetToExternalLinks: true,
                 defaultProtocol: 'https://',
                 toggleDownloadable: {
                     mode: 'manual',
                     label: 'Downloadable',
                     attributes: {
                         download: 'file'
                     }
                 }
             }
         },
         // https://ckeditor.com/docs/ckeditor5/latest/features/mentions.html#configuration
         mention: {
             feeds: [
                 {
                     marker: '@',
                     feed: [
                         '@apple', '@bears', '@brownie', '@cake', '@cake', '@candy', '@canes', '@chocolate', '@cookie', '@cotton', '@cream',
                         '@cupcake', '@danish', '@donut', '@dragée', '@fruitcake', '@gingerbread', '@gummi', '@ice', '@jelly-o',
                         '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie', '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                         '@sugar', '@sweet', '@topping', '@wafer'
                     ],
                     minimumCharacters: 1
                 }
             ]
         },
         // The "super-build" contains more premium features that require additional configuration, disable them below.
         // Do not turn them on unless you read the documentation and know how to configure them and setup the editor.
         removePlugins: [
             // These two are commercial, but you can try them out without registering to a trial.
             // 'ExportPdf',
             // 'ExportWord',
             'CKBox',
             'CKFinder',
             'EasyImage',
             // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
             // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
             // Storing images as Base64 is usually a very bad idea.
             // Replace it on production website with other solutions:
             // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
             // 'Base64UploadAdapter',
             'RealTimeCollaborativeComments',
             'RealTimeCollaborativeTrackChanges',
             'RealTimeCollaborativeRevisionHistory',
             'PresenceList',
             'Comments',
             'TrackChanges',
             'TrackChangesData',
             'RevisionHistory',
             'Pagination',
             'WProofreader',
             // Careful, with the Mathtype plugin CKEditor will not load when loading this sample
             // from a local file system (file://) - load this site via HTTP server if you enable MathType
             'MathType'
         ]
     }).then(editor => {
         editorInstance = editor;

         // Save initial form state
         let initialFormData = getFormState();

         // Monitor changes
         editor.model.document.on('change:data', () => {
             checkFormChanges();
         });

         $('body').on('change', '#choices-publish-status-input', function () {
             checkFormChanges();
         });

         // Disable the submit button initially
         $('#submitButton').prop('disabled', true);

         // Function to get the current form state
         function getFormState() {
             return {
                 content: editor.getData(), // Get CKEditor content
                 status: $('#choices-publish-status-input').val() // Get select value
             };
         }

         // Compare the initial and current form data
         function isFormChanged(initial, current) {
             return JSON.stringify(initial) !== JSON.stringify(current);
         }

         // Check if the form has changed
         function checkFormChanges() {
             const currentFormData = getFormState();
             if (isFormChanged(initialFormData, currentFormData)) {
                 $('#submitButton').prop('disabled', false);
             } else {
                 $('#submitButton').prop('disabled', true);
             }
         }
     });

     /*$(document).ready(function () {

         let initialFormData = getFormState();

         // Disable the submit button by default
         $('#submitButton').prop('disabled', true);

         // Function to get the current form state
         function getFormState() {
             return {
                 content: CKEDITOR.instances['ckeditor-classic'].getData(), // Get CKEditor content
                 status: $('#status').val()
             };
         }

         // Compare two objects to check if form data has changed
         function isFormChanged(initial, current) {
             return JSON.stringify(initial) !== JSON.stringify(current);
         }

         // Monitor changes in CKEditor and the select box
         function monitorChanges() {
             // Monitor CKEditor changes
             CKEDITOR.instances['ckeditor-classic'].on('change', function () {
                 checkFormChanges();
             });

             // Monitor select box changes
             $('#status').on('change', function () {
                 checkFormChanges();
             });
         }

         // Check if the form has changed and enable/disable the submit button
         function checkFormChanges() {
             let currentFormData = getFormState();
             if (isFormChanged(initialFormData, currentFormData)) {
                 $('#submitButton').prop('disabled', false);
             } else {
                 $('#submitButton').prop('disabled', true);
             }
         }

         // Start monitoring changes
         monitorChanges();

     });*/
 </script>
@stop
