@include('components.forms.input', [
  'label' => $label,
  'name' => $name,
  'value' => $value,
  'class' => "mb-2"
])

<script type="text/javascript">
  let radioNameList = '{{implode(",", $items)}}'.split(",").map((item) => {
    return `[name="${item}"]`
  }).toString()
  let watchedElements = document.querySelectorAll(radioNameList);
  watchedElements.forEach((el) => {
    el.addEventListener('change', (ev) => {
      if(radioNameList.includes(ev.target.name)) {
        let checkedRadios = radioNameList.replaceAll("]", "]:checked")
        checkedRadios = Object.values(document.querySelectorAll(checkedRadios))
        let totalScore = checkedRadios.reduce((total, el)=> total + parseInt(el.dataset.score), 0)
        document.getElementsByName("{{$name}}")[0].value = totalScore
        console.log(totalScore);
      }
    })
  })
  // radioNameList.forEach( (name) => {
  //   document.getElementsByName(name).forEach((el) => {
  //     el.addEventListener("change", function(event){
  //       console.log("changed");
  //     })
  //   })
  // })
  console.log(radioNameList);
</script>
