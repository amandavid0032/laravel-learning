@php
$user="Aman";
$fruits=["apple","orange","aman","david"];
@endphp


<script>
var data={{Js::from($fruits)}};
data.forEach(function(entry){

    console.log(entry);
})
</script>