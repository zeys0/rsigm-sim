@if($script != null)
    @push('javascript')
      <script src="{{ asset($script) }}"></script>
    @endpush
  @endif
