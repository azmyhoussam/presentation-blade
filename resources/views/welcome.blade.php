
  

@foreach($drari as $hh)
    <h3>hello {{$hh['nom']}}</h3>
    <h3>my age {{$hh['age']}}</h3>

    @if($hh ['age']>= 18)
        <p>majeur</p>
    @else
        <p>mineur</p>   
    @endif  

@endforeach

