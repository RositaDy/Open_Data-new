
@extends('layouts.app')

@section('content')
<script type="application/javascript">
  function getIP(json) {
    // document.write("My public IP address is: ", json.ip);
    // console.log(json.ip)
    alert(json.ip);
  }
</script>
<script type="application/javascript" src="http://ipinfo.io/?format=jsonp&callback=getIP"></script>
@endsection
