@extends("layout.app")
@section("content")
<div class="wrap">
        <a class="btn btn-primary" href="{{ route("img_gallary.index") }}">Back</a> <br/><br/>
		<div class="card shadow">
			@if (Session::has('success'))
				{{ Session::get('success') }}
			@endif
			<div class="card-body">
				<h2>Upload Images</h2>
				<form action="{{ route("img_gallary.store") }}" method="POST" enctype="multipart/form-data">
                    @csrf
					<div class="form-group">
						<label for="">Upload Photo</label>
						<input name="image_path[]" multiple class="form-control" type="file">
						@error('image_path')
						<p style="color:red">{{ $message }}</p>
						@enderror
						
					</div>
					<div class="form-group">
						<input class="btn btn-primary" type="submit" value="Upload Image">
					</div>
				</form>
			</div>
		</div>
	</div>
@endsection