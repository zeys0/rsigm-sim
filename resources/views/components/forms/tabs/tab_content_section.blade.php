<div class="tab-pane fade {{ $tabIndex == 0 ? 'show active' : '' }}"
    id="area-tab-{{ $tabIndex }}-{{ $riwayatPasien->id }}" role="tabpanel" style="min-height: 300px;">
    @foreach ($tab as $column)
    <div class="card-header">
        <div class="card-title">{{ $column['section'] }}</div>
    </div>
    <div class="card-body">
        <div class="row">
            @foreach ($column['content'] as $sectionedColumn)
            @include('components.forms.tabs.section_content', [
                'tab' => $column['content'],
                'column' => $sectionedColumn,
                'data' => $data,
            ])
            @endforeach
        </div>
    </div>
    @endforeach
</div>
