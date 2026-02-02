@php
  $count = count($content);
  $formClass = 'col-md-' . (12 / $count);
@endphp

@for($i = 0; $i < $count; $i++)
  <div class="{{ $formClass }} col-12" style="padding: 0px">
    @include(
      'components.forms.tabs.section_content',
      [
        'tab' => $tab,
        'column' => $content[$i],
        'data' => $data,
        'style' => $style ?? ''
      ]
    )
  </div>
@endfor
