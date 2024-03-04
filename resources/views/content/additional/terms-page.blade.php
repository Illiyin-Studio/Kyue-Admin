@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - Staff')

@section('vendor-style')
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.0-rc.2/dist/quill.snow.css" rel="stylesheet" />
@endsection

@section('vendor-script')
    <script src="{{ asset('assets/vendor/libs/masonry/masonry.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.0-rc.2/dist/quill.js"></script>
    
    <script>
    $(document).ready(() => {
        var currentLevel = '{{ Session('level');}}';

        if (currentLevel == 3) {
            $('li.menu-header span.menu-header-text:contains("Admin")').parent().remove();
            $('li.menu-item a div:contains("Admin")').parent().parent().remove();
        }

        
        const quill = new Quill('#editor', {
            modules: {
                toolbar: [
                [{ header: [1, 2, 3, 4, false] }],
                ['bold', 'italic', 'underline'],
                ['code-block'],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ],
            },
            placeholder: 'Terms Of Service Content...',
            theme: 'snow',  
        });
        quill.clipboard.dangerouslyPasteHTML(0, '{{$terms->content}}');
        // const html = quill.getSemanticHTML(0);

        $('#editTermsBtn').on('click', function(){
            $(this).hide();
            $('#editorWrapper').show();
            $('#cancelTermsBtn').show();
            $('#saveTermsBtn').show();
            $('#termsContent').hide();
        });
        $('#saveTermsBtn').on('click', function(){
            const htmlData = quill.getSemanticHTML(0);
            console.log(htmlData);
            $.ajax({
                type: 'POST',
                url: '/additional-terms-store',
                data: {
                    title: '{{$terms->title}}',
                    content: htmlData
                },
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    console.log(response);
                    $('#saveTermsBtn').hide();
                    $('#cancelTermsBtn').hide();
                    $('#editorWrapper').hide();
                    $('#editTermsBtn').show();
                    $('#termsContent').text(response.data.content);
                    $('#termsContent').show();
                    location.reload();
                },
                error: function(xhr) {
                    console.error(xhr);
                }
            });
        });
        $('#cancelTermsBtn').on('click', function(){
            $(this).hide();
            $('#saveTermsBtn').hide();
            $('#editorWrapper').hide();
            $('#termsContent').show();
            $('#editTermsBtn').show();
        });
        console.log(html);
    })
</script>
@endsection

@section('content')
    <div class="py-3 mb-4 d-flex align-items-center justify-content-between">
        <h4 class="fw-bold ">
            <span class="text-muted fw-light">Additional /</span> Terms
        </h4>
        <!-- <a class="btn btn-primary text-white">Add Data</a> -->
    </div>

    <div class="card">
        <h4 class="card-header">Terms Of Service</h4>
        <div class="card-body">
            <div id="editorWrapper" style="display: none;">
                <div id="editor"></div>
            </div>
            <div id="termsContent">{!! $terms->content !!}</div>
        </div>
        <div class="card-footer">
            <div class="d-flex justify-content-end gap-2">
                <button id="cancelTermsBtn" type="button" class="btn btn-danger " style="display: none;">Cancel</button>
                <button id="editTermsBtn" type="submit" class="btn btn-primary ">Edit</button>
                <button id="saveTermsBtn" type="submit" class="btn btn-success " style="display: none;">Save</button>
            </div>
        </div>
    </div>
@endsection
