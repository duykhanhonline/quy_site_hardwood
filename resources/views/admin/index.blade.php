@extends('layouts.admin')



@section("content")
<style>
	
.m_image > img{

	width: 100%;
}
.show-image > img{

	width: 100%;
} 	
</style>
<br/>
<br/>
	@if(!$edit)
	<div class="container">
		<ul>
			@foreach($service as $a)
			<li><a href="/service-edit?id={{ $a->id }}">{{ $a->title }} </a></li>	

			@endforeach

		</ul>
		
	</div>
	@else
	<div class="container">
		
		<div class="row">
			
			<div class="col-md-10 col-md-offset-1">
				
				<form method="POST" action="/service-update">
					<input type="hidden" name="id" value="{{ $current->id }}" />
					<input type="hidden" name="type" value="service" />
					<input type="hidden" name="_token" value="{{ csrf_token() }}" />
  					<div class="form-group">
    					<label for="exampleInputEmail1">Service title</label>
    					<input name="title" type="text" class="form-control" value="{{ $current->title }}">
					</div>
					<div class="form-group">
    					<label for="exampleInputEmail1">Service text</label>
    					<input name="short_text" type="text" class="form-control" value="{{ $current->short_text }}">
					</div>
					<div class="form-group">
    					<input name="status" class="form-check-input" type="checkbox" value="1" <?php echo $current->status == 1 ? "checked":"" ?> >
  						<label class="form-check-label" for="defaultCheck1">
    							Status
  						</label>
					</div>
					<div class="form-group">
						
						<button type="submit" href="#" class="btn btn-lg btn-hollow">Update</button>
					</div>
				</form>
			</div>
		</div>
		<br/>
		<br/>
		<form method="POST" action="/service-update" enctype="multipart/form-data">
			<input type="hidden" name="id" value="{{ $current->id }}" />
			<input type="hidden" name="type" value="image_upload" />
			<input type="hidden" name="_token" value="{{ csrf_token() }}" />
			<div class="row">
				
				<div class="col-md-10 col-md-offset-1">
					<h3>Upload images</h3>
					<input type="file" name="m_images[]" multiple id="gallery-photo-add">
				</div>
				<div class="col-md-10 col-md-offset-1 ">
					<div class="row gallery">
					</div>
				</div>
				<div class="col-md-10 col-md-offset-1 ">
					<br/>
					<button type="submit" href="#" class="btn btn-lg btn-hollow">Upload</button>
				</div>
				
			</div>
			<br/>
			<div class="row">
				<div class="col-md-10 col-md-offset-1 ">
					<div class="row">
						<?php foreach($images as $img):?>
							<div class="col-md-3 show-image">
								<img src="<?php echo '/image_upload/small/' . $img->path?>"/>
								<a target="_blank" href="/image-delete-me?id=<?php echo $img->id?>&status=true&path=<?php echo $img->path?>" data-id="<?php echo $img->id?>">Delete</a>
							</div>

						<?php endforeach?>
					</div>
				</div>
			</div>
		</form>
	</div>
	@endif

<script>
	
$(function() {
    // Multiple images preview in browser
    var imagesPreview = function(input, placeToInsertImagePreview) {
        if (input.files) {
            var filesAmount = input.files.length;
            for (i = 0; i < filesAmount; i++) {
                var reader = new FileReader();
                reader.onload = function(event) {
                	var cols = $($.parseHTML('<div>')).addClass("col-md-3 m_image")
                    $($.parseHTML('<img>')).attr('src', event.target.result).appendTo(cols)
                    //console.log(cols)
                    //cols.appendTo(placeToInsertImagePreview);
                    cols.appendTo(placeToInsertImagePreview)
                    //placeToInsertImagePreview.prepend(cols)
                }
                reader.readAsDataURL(input.files[i]);
            }
        }
    };

    $('#gallery-photo-add').on('change', function() {
        imagesPreview(this, 'div.gallery');
    });
});	
</script>	
@stop