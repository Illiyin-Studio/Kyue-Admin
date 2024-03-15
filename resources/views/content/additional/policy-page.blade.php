@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Staff')

@section('vendor-style')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.0-rc.2/dist/quill.snow.css" rel="stylesheet" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/masonry/masonry.js') }}"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/41.2.0/super-build/ckeditor.js"></script>
    
    <script>
    $(document).ready(() => {
        var currentLevel = '{{ Session('level');}}';

        if (currentLevel == 3) {
            $('li.menu-header span.menu-header-text:contains("Admin")').parent().remove();
            $('li.menu-item a div:contains("Admin")').parent().parent().remove();
        }
        let editor;
        CKEDITOR.ClassicEditor.create(document.getElementById("editor"), {
            toolbar: {
                items: [
                    'undo', 'redo','|',
                    'heading', '|',
                    'bold', 'italic', 'underline', 'code', 'subscript', 'superscript', 'link', 'removeFormat', '|',
                    'bulletedList', 'numberedList', '|',
                    'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor', 'highlight', '|',
                    'alignment', '|',
                ],
                shouldNotGroupWhenFull: true
            },
            list: {
                properties: {
                    styles: true,
                    startIndex: true,
                    reversed: true
                }
            },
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
            placeholder: 'Describe your Privacy & Policy',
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
            fontSize: {
                options: [ 10, 12, 14, 'default', 18, 20, 22 ],
                supportAllValues: true
            },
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
            htmlEmbed: {
                showPreviews: true
            },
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
            removePlugins: [
                // These two are commercial, but you can try them out without registering to a trial.
                'ExportPdf',
                'ExportWord',
                'AIAssistant',
                'CKBox',
                'CKFinder',
                'EasyImage',
                // This sample uses the Base64UploadAdapter to handle image uploads as it requires no configuration.
                // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/base64-upload-adapter.html
                // Storing images as Base64 is usually a very bad idea.
                // Replace it on production website with other solutions:
                // https://ckeditor.com/docs/ckeditor5/latest/features/images/image-upload/image-upload.html
                'Base64UploadAdapter',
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
                // from a local file system (file://) - load this site via HTTP server if you enable MathType.
                'MathType',
                // The following features are part of the Productivity Pack and require additional license.
                'SlashCommand',
                'Template',
                'DocumentOutline',
                'FormatPainter',
                'TableOfContents',
                'PasteFromOfficeEnhanced',
                'CaseChange'
            ]
        }).then( newEditor => {
            editor = newEditor;
        }).catch( error => {
            console.error( error );
        } );

        $('#editPolicyBtn').on('click', function(){
            $(this).hide();
            $('#editorWrapper').show();
            $('#cancelPolicyBtn').show();
            $('#savePolicyBtn').show();
            $('#policyContent').hide();
        });
        $('#savePolicyBtn').on('click', function(){
            const htmlData = editor.getData();
            
            $.ajax({
                type: 'POST',
                url: '/additional-policy-store',
                data: {
                    title: '{{$policy->title}}',
                    content: htmlData
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    $('#savePolicyBtn').hide();
                    $('#cancelPolicyBtn').hide();
                    $('#editorWrapper').hide();
                    $('#editPolicyBtn').show();
                    $('#policyContent').text(response.data.content);
                    $('#policyContent').show();
                    location.reload();
                },
                error: function(xhr) {
                    console.error(xhr);
                }
            });
        });
        $('#cancelPolicyBtn').on('click', function(){
            $(this).hide();
            $('#savePolicyBtn').hide();
            $('#editorWrapper').hide();
            $('#policyContent').show();
            $('#editPolicyBtn').show();
        });
    })
</script>
@endsection

@section('content')
    <div class="py-3 mb-4 d-flex align-items-center justify-content-between">
        <h4 class="fw-bold ">
            <span class="text-muted fw-light">Additional /</span> Privacy & Policy
        </h4>
        <!-- <a class="btn btn-primary text-white">Add Data</a> -->
    </div>

    <div class="card">
        <h4 class="card-header">Privacy & Policy</h4>
        <div class="card-body">
            <div id="editorWrapper" style="display: none;">
                <textarea id="editor">
                {{$policy->content}}
                </textarea>
            </div>
            <div id="policyContent">{!! $policy->content !!}</div>
        </div>
        <div class="card-footer">
            <div class="d-flex justify-content-end gap-2">
                <button id="cancelPolicyBtn" type="button" class="btn btn-danger " style="display: none;">Cancel</button>
                <button id="editPolicyBtn" type="submit" class="btn btn-primary ">Edit</button>
                <button id="savePolicyBtn" type="submit" class="btn btn-success " style="display: none;">Save</button>
            </div>
        </div>
    </div>
@endsection
