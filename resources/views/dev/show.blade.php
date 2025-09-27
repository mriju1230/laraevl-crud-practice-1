@extends("layout.app")
@section("content")
<div class="wrap-table ">
    <a class="btn btn-primary" href="{{ route("dev.index") }}">Back</a> <br/><br/>
    <div class="card">
        <div class="card-header">
            <h4>Showing Data</h2>
        </div>
        <div class="card-body">
            <h4>Name: {{ $dev->name }}</h2>
            <h5>Age: {{ $dev ->age }}</h3>
            <h5>Skill: {{ $dev ->skill }}</h3>
            <h5>Location: {{ $dev ->location }}</h3>
        </div>
    </div>
</div>
@endsection