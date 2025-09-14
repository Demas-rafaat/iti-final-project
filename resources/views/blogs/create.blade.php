<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bootstrap Form</title>
  <!-- رابط Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">

  <div class="container">
    <form method="POST"action="{{ route('blogs.store') }}" enctype="multipart/form-data" >
         @csrf
      <!-- Title -->
      <div class="mb-3">
        <label for="name" class="form-label">Title</label>
        <input type="text" class="form-control"name='name' id="name" placeholder="" required >
      </div>

      <!-- Description -->
      <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea class="form-control"name="description" id="description" rows="3" required></textarea>
      </div>

      <!-- Post Creator -->
      <div class="mb-3">
        <label for="creator" class="form-label">Post Creator</label>
           <select name='post_creator' class="form-control">
             @foreach ($user as $users )
            <option value="{{ $users->id }}">{{ $users->name }}</option>
         @endforeach
           </select>
            </div>

   {{-- <!-- photo -->
      <div class="mb-3">
        <label for="photo" class="form-label">photo</label>
         <input type="file" name="photo" required>
@if(session('path'))
    <p>Uploaded file:</p>
    <img src="{{ asset('storage/' . session('path')) }}" width="200">
@endif
      </div> --}}
      <!-- photo -->
<div class="mb-3">
    <label for="photo" class="form-label">Photo</label>
    <input type="file" name="photo" id="photo" class="form-control" required onchange="previewImage(event)">

    <img id="preview" src="#" alt="Preview" style="display:none; width:200px; margin-top:10px;">
</div>

<script>
function previewImage(event) {
    let reader = new FileReader();
    reader.onload = function(){
        let output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>



     <button type="submit" class="btn btn-success">Submit</button>





    </form>
  </div>

  <!-- سكربت Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
