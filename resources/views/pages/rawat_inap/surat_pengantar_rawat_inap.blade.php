@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-3">
        @include('components.admin.sidebars.list')
    </div>

    <div class="col-md-9">
        <div class="card p-4">
            <h3>{{ $form['title'] ?? 'Surat Pengantar Rawat Inap' }}</h3>
            <hr>

            <form action="{{ route('rawat_inap.store') }}" method="POST">
                @csrf

                @foreach ($form['fields'] as $field)
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">{{ $field['label'] }}</label>
                        <div class="col-sm-9">
                            @if ($field['type'] === 'input')
                                <input type="text"
                                       name="{{ $field['name'] }}"
                                       class="form-control"
                                       placeholder="{{ $field['placeholder'] ?? '' }}">
                            @elseif ($field['type'] === 'textarea')
                                <textarea name="{{ $field['name'] }}"
                                          class="form-control"
                                          placeholder="{{ $field['placeholder'] ?? '' }}"></textarea>
                            @elseif ($field['type'] === 'checkbox')
                                @foreach($field['options'] as $option)
                                    <div class="form-check">
                                        <input type="checkbox"
                                               name="{{ $option['name'] ?? $field['name'].'[]' }}"
                                               class="form-check-input"
                                               value="1">
                                        <label class="form-check-label">{{ $option['label'] }}</label>
                                    </div>
                                @endforeach
                            @elseif ($field['type'] === 'radio')
                                @foreach($field['options'] as $option)
                                    <div class="form-check">
                                        <input type="radio"
                                               name="{{ $field['name'] }}"
                                               class="form-check-input"
                                               value="{{ $option['value'] }}">
                                        <label class="form-check-label">{{ $option['label'] }}</label>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                @endforeach

                <div class="d-flex justify-content-between mt-4">
                    <button type="reset" class="btn btn-warning">Reset</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>

            <div class="mt-4">
                <div class="row">
                    <div class="col-md-6">
                        <label>Rujukan dari</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label>Rujukan ke</label>
                        <input type="text" class="form-control">
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
