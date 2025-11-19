@if(session('msg'))
<div class="mesage">

    <div class="alert alert-success">
        {{session('msg')}}
    </div>
</div>
@endif

@if($errors->any())
<div class="message">
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif