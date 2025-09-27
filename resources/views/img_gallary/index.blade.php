@extends("layout.app")
@section("content")
<div class="wrap-table ">
	<a class="btn btn-primary" href="{{ route("img_gallary.create") }}">Upload New Images</a> <br/><br/>
		<div class="card shadow">
			<div class="card-body">
				<h2>Gallery</h2>				
				<div class="gallery">
					@foreach ($images as $image)
					<img src="upload/{{ $image->image_path }}" alt="">
					@endforeach
				</div>				
			</div>
		</div>
	</div>
	

@endsection