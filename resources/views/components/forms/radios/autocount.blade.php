@include('components.forms.input', [
  'label' => $label,
  'name' => $name,
  'value' => $value,
  'class' => "mb-2"
])

<script type="text/javascript">
  var radioNameList = '{{implode(",", $items)}}'.split(",").map((item) => {
    return `[name="${item}"]`
  }).toString()
  var watchedElements = document.querySelectorAll(radioNameList);
  watchedElements.forEach((el) => {
    el.addEventListener('change', (ev) => {
      if(radioNameList.includes(ev.target.name)) {
        var checkedRadios = radioNameList.replaceAll("]", "]:checked")
        checkedRadios = Object.values(document.querySelectorAll(checkedRadios))
        var totalScore = checkedRadios.reduce((total, el)=> total + parseInt(el.dataset.score), 0)
        document.getElementsByName("{{$name}}")[0].value = totalScore
        console.log(totalScore);
      }
    })
  })
</script>
