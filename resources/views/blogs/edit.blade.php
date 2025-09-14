 this is an edit page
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
    <form method="POST"action="{{ route('blogs.update',$posts['id']) }}" >
         @csrf
         @method('PUT')
      <!-- Title -->
      <div class="mb-3">
        <label for="name" class="form-label">Title</label>
        <input type="text" class="form-control"name='name'value={{ $posts['name'] }} id="name" placeholder="">
      </div>

      <!-- Description -->
      <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <input class="form-control"name="description"value={{ $posts['description'] }} id="description" rows="3"></input>
      </div>


      <!-- Post Creator -->
      <div class="mb-3">
        <label for="creator" class="form-label">Post Creator</label>
           <select name='post_creator' class="form-control">
             @foreach ($user as $users )
            <option @if($users->id == $posts->user_id) selected @endif value="{{ $users->id }}">{{ $users->name }}</option>
         @endforeach
           </select>
            </div>



    <form action='{{ route('blogs.index') }}' method='POST'>

<button type="submit" class="btn btn-primary">update</button>

    </form>



    </form>
  </div>

  <!-- سكربت Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
