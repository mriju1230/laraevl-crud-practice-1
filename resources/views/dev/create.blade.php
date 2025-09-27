@extends("layout.app")
@section("content")
<div class="wrap">
        <a class="btn btn-primary" href="{{ route("dev.index") }}">Back</a> <br/><br/>
		<div class="card shadow">
			<div class="card-body">
				<h2>Create Developer</h2>
				<form action="{{ route("dev.store") }}" method="POST">
                    @csrf
					<div class="form-group">
						<label for="">Name</label>
						<input name="name" class="form-control" type="text">
					</div>
					<div class="form-group">
						<label for="">Age</label>
						<input name="age" class="form-control" type="text">
					</div>
					<div class="form-group">
						<label for="">Location</label>
						<input name="location" class="form-control" type="text">
					</div>
					<div class="form-group">
						<label for="">Skill</label>
						<input name="skill" class="form-control" type="text">
					</div>
					<div class="form-group">
						<input class="btn btn-primary" type="submit" value="Sign Up">
					</div>
				</form>
			</div>
		</div>
	</div>
@endsection