@extends("layout.app")
@section("content")
<div class="wrap-table ">
	<a class="btn btn-primary" href="{{ route("dev.create") }}">Create New Developer</a> <br/><br/>
		<div class="card shadow">
			<div class="card-body">
				<h2>All Data</h2>
				<table class="table table-striped">
					<thead>
						<tr>
							<th>#</th>
							<th>Name</th>
							<th>Age</th>
							<th>Skill</th>
							<th>Location</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						@foreach ($developers as $dev)
						<tr>
							<td>1</td>
							<td>{{$dev ->name}}</td>
							<td>{{ $dev ->age }}</td>
							<td>{{ $dev ->skill }}</td>
							<td><img src="assets/media/img/pp_photo/istockphoto-615279718-612x612.jpg" alt=""></td>
							<td>
								<a class="btn btn-sm btn-info" href="{{ route('dev.show', $dev ->id) }}">View</a>
								<a class="btn btn-sm btn-warning" href="{{ route('dev.edit', $dev->id) }}">Edit</a>
								<form class="d-inline" action="{{ route('dev.destroy', $dev->id) }}" method="post">
									@csrf
									@method('DELETE')
									<button class="btn btn-danger btn-sm">Delete</button>
								</form>
							</td>
						</tr>
						@endforeach
					</tbody>
				</table>
			</div>
		</div>
	</div>
	

@endsection