@extends("layout.app")
@section("content")
<div class="wrap">
        <a class="btn btn-primary" href="{{ route("dev.index") }}">Back</a> <br/><br/>
		<div class="card shadow">
			<div class="card-body">
				<h2>Edit Developer</h2>
				<form action="{{ route("dev.update", $dev->id) }}" method="POST">
                    @csrf
                    @method("PUT")
					<div class="form-group">
						<label for="">Name</label>
						<input name="name" value="{{ $dev->name }}" class="form-control" type="text">
					</div>
					<div class="form-group">
						<label for="">Age</label>
						<input name="age" value="{{ $dev->age }}" class="form-control" type="text">
					</div>
					<div class="form-group">
						<label for="">Location</label>
						<input name="location" value="{{ $dev->location }}" class="form-control" type="text">
					</div>
					<div class="form-group">
						<label for="">Skill</label>
						<input name="skill" value="{{ $dev->skill }}" class="form-control" type="text">
					</div>
					<div class="form-group">
						<input class="btn btn-primary" type="submit" value="Update Now">
					</div>
				</form>
			</div>
		</div>
	</div>
@endsection