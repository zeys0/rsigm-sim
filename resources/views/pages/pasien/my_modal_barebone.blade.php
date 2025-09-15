@extends('layouts.master')

@section('css')
{{-- You can add any custom CSS for your modal here if needed --}}
@endsection

@section('body')

<div class="page-inner">
    <div class="card">
        <div class="card-header">
            <div class="card-title">My Page Content</div>
        </div>
        <div class="card-body">
            {{-- The content from your other file (like formRekamMedisOld) will be injected here. --}}
            {{-- That content should contain the button that calls open_my_custom_modal(). --}}
            {!! $injectedContent ?? '<h1>No content was injected.</h1>' !!}
        </div>
    </div>
</div>


{{-- ====================================================================== --}}
{{-- THE MODAL'S HTML STRUCTURE --}}
{{-- ====================================================================== --}}
<div class="modal fade" id="my-custom-modal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">

            {{-- Modal Header --}}
            <div class="modal-header">
                <h5 class="modal-title">My Custom Modal Title</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            {{-- Modal Body --}}
            <div class="modal-body">
                <p>Here is where you put your form fields or any other content.</p>
                <input type="text" class="form-control" placeholder="Example input">
            </div>

            {{-- Modal Footer --}}
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="save_my_custom_modal()">Save Changes</button>
            </div>

        </div>
    </div>
</div>

@endsection

@push('javascript')
<script>
// ======================================================================
// THE JAVASCRIPT TO CONTROL THE MODAL
// ======================================================================
function open_my_custom_modal() {
    console.log('Opening modal...');
    $('#my-custom-modal').modal('show');
}

function save_my_custom_modal() {
    console.log('Save button clicked!');
    alert('Save logic would go here!');
    $('#my-custom-modal').modal('hide');
}
</script>
@endpush
