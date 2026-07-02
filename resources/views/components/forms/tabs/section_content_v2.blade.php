<div class="col-12">
  <div class="row">
    @foreach ($column as $formItem)
      @switch($formItem['type'] ?? 'column_title')
        @case('column')
          @include(
            'components.forms.tabs.section_column',
            [
              'count'     => $formItem['count'] ?? 1,
              'content'   => $formItem['content'] ?? [],
              'data'      => $data,
              'style'     => $formItem['style'] ?? ''
            ]
          )
          @break

        @case('line')
          <hr>
          @break

        @case('mukosa')
          @include(
            'pages.odontogram.form_mukosa',
            [
              'log_type'    => $riwayatPasien->tipe,
              'riwayatId'   => $riwayatPasien->id,
              'dataMukosa'  => isset($dataMukosa) ? $dataMukosa : []
            ]
          )
          @break

        @case('mukosa_v2')
          @include(
            'pages.odontogram.form_mukosa_v2',
            [
              'name'        => $formItem['name'] ?? null,
              'log_type'    => $riwayatPasien->tipe,
              'riwayatId'   => $riwayatPasien->id,
              'dataMukosa'  => (isset($detail) ? \App\LogOdontogram::where('log_id', $detail->id)->where('keterangan', 'Mukosa')->where('form_id', $formItem['name'])->first() : null),
              'data'        => $data
            ]
          )
          @break

        @case('odontogram')
          @include(
            'pages.odontogram.form_odontogram',
            [
              'log_type'    => $riwayatPasien->tipe,
              'riwayatId'   => $riwayatPasien->id,
              'dataOdontogram'  => isset($dataOdontogram) ? $dataOdontogram : []
            ]
          )
          @break

        @case('odontogram_v2')
          @include(
            'pages.odontogram.form_odontogram_v2',
            [
              'name'          => $formItem['name'] ?? null,
              'log_type'      => $riwayatPasien->tipe,
              'riwayatId'     => $riwayatPasien->id,
              'dataOdontogram'=> (isset($detail) ? \App\LogOdontogram::where('log_id', $detail->id)->where('keterangan', 'Odontogram')->where('form_id', $formItem['name'])->first() : null),
              'data'          => $data
            ]
          )
          @break

        @case('assessment_nyeri')
          @include(
            'pages.oral_screening.form_assessment_nyeri',
            [
              'name'            => $formItem['name'] ?? null,
              'value'           => isset($formItem['name']) ? ($data[$formItem['name']] ?? '') : $data,
              'required'        => isset($formItem['required']) ? true : false,
            ]
          )
          @break

        @case('icd9')
          @include('components.forms.icd.icd9',
            [
              'name' => $formItem['name'] ?? null,
              'label' => $formItem['label'] ?? null,
              'required' => isset($formItem['required']) ? true : false,
              'data' => $data,
            ]
          )
          @break

        @case('icd10')
          @include('components.forms.icd.icd10',
            [
              'name' => $formItem['name'] ?? null,
              'label' => $formItem['label'] ?? null,
              'required' => isset($formItem['required']) ? true : false,
              'data' => $data,
            ]
          )
          @break
        @case('icd9_operasi')
          @include('components.forms.icd.icd9_operasi',
            [
              'name' => $formItem['name'] ?? null,
              'label' => $formItem['label'] ?? null,
              'required' => isset($formItem['required']) ? true : false,
            ]
          )
          @break

        @case('icd10_operasi')
          @include('components.forms.icd.icd10_operasi',
            [
              'name' => $formItem['name'] ?? null,
              'label' => $formItem['label'] ?? null,
              'required' => isset($formItem['required']) ? true : false,
            ]
          )
          @break

        @case('info_clinical_status')
          @include('pages.satusehat.info_clinical_status')
          @break

        @case('canvas_drawer')
          @include('components.forms.canvas_drawer',
          [
            'label'           => $formItem['label'] ?? null,
            'style'           => $formItem['style'] ?? null,
            'name'            => $formItem['name'] ?? null,
            'placeholder'     => $formItem['placeholder'] ?? null,
            'value'           => isset($formItem['name']) ? ($data[$formItem['name']] ?? '') : $data,
            'readonly'        => (isset($riwayatPasien) && $riwayatPasien['status'] === 'Done') || isset($formItem['readonly']) ? true : false,
            'required'        => isset($formItem['required']) ? true : false,
            'formClass'       => $formItem['formClass'] ?? 'col-12',
            'image'           => $formItem['image'] ?? null,
            'width'           => $formItem['width'] ?? 300,
            'height'          => $formItem['height'] ?? 500,
            'colors'          => $formItem['colors'] ?? null,
            'brush_size'      => $formItem['brush_size'] ?? null,
            'eraser_size'     => $formItem['eraser_size'] ?? null,
            'save_targets'    => $formItem['save_targets'] ?? [],
            'save_event'      => $formItem['save_event'] ?? null,
          ])
          @break

        @case('resep')
          @include(
            'pages.resep.form_resep',
            [
              'form' => $formItem,
              'data' => $data ?? []
            ]
          )
          @break

        @case('hidden')
          <input type="hidden" name="{{ $formItem['name'] }}" value="{{ $data[$formItem['name']] ?? '' }}">
          @break

        @case('button_assign')
          @include('components.forms.button_assign', [
            'name'   => $formItem['name'],
            'data'   => $data,
            'detail' => $detail ?? null,
          ])
          @break

        @default
          @include(
            'components.forms.' . ($formItem['type'] ?? 'column_title'),
            [
              'label'           => $formItem['label'] ?? null,
              'style'           => $formItem['style'] ?? null,
              'name'            => $formItem['name'] ?? null,
              'placeholder'     => $formItem['placeholder'] ?? null,
              'value'           => isset($formItem['name']) ? ($data[$formItem['name']] ?? '') : $data,
              'readonly'        => (isset($riwayatPasien) && $riwayatPasien['status'] === 'Done') || isset($formItem['readonly']) ? true : false,
              'required'        => isset($formItem['required']) ? true : false,
              'options'         => $formItem['options'] ?? null,
              'items'           => $formItem['items'] ?? null,
              'unit'            => $formItem['unit'] ?? null,
              'checkboxEtcName' => $formItem['checkboxEtcName'] ?? null,
              'multiple'        => $formItem['multiple'] ?? null,
              'class'           => $formItem['class'] ?? null,
              'src'             => $formItem['src'] ?? null,
              'notAllowed'      => $formItem['notAllowed'] ?? null,
              'url'             => $formItem['url'] ?? null,
              'data'            => $data,
              'info'            => $formItem['information'] ?? null,
              'formClass'       => $formItem['formClass'] ?? 'col-12',
              'show'            => $formItem['show'] ?? null,
              'detail'          => $detail ?? null,
              'script'          => $formItem['script'] ?? null,
              'properties'      => $formItem['properties'] ?? ''
            ]
          )
      @endswitch
    @endforeach
  </div>
</div>
