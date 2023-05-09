<div class="col-md-{{ 12 / sizeof($tab) }}">
  @foreach ($column as $formItem)
    @switch($formItem['type'])
      @case('mukosa')
        @include(
          'pages.odontogram.form_mukosa',
          [
            'log_type'    => $riwayatPasien->tipe,
            'riwayatId'   => $riwayatPasien->id,
            'dataMukosa'  => $dataMukosa
          ]
        )
        @break

      @case('odontogram')
        @include(
          'pages.odontogram.form_odontogram',
          [
            'log_type'    => $riwayatPasien->tipe,
            'riwayatId'   => $riwayatPasien->id,
            'dataMukosa'  => $dataOdontogram
          ]
        )
        @break

      @case('icd9')
        @include('components.forms.icd.icd9',
          [
            'label' => $formItem['label'] ?? null,
            'required' => isset($formItem['required']) ? true : false,
          ]
        )
        @break

      @case('icd10')
        @include('components.forms.icd.icd10',
          [
            'label' => $formItem['label'] ?? null,
            'required' => isset($formItem['required']) ? true : false,
          ]
        )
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
            'readonly'        => $riwayatPasien['status'] === 'Done' || isset($formItem['readonly']) ? true : false,
            'required'        => isset($formItem['required']) ? true : false,
            'options'         => $formItem['options'] ?? null,
            'unit'            => $formItem['unit'] ?? null,
            'checkboxEtcName' => $formItem['checkboxEtcName'] ?? null,
            'multiple'        => $formItem['multiple'] ?? null,
            'class'           => $formItem['class'] ?? null
          ]
        )
    @endswitch
  @endforeach
</div>
