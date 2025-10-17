<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Messages</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="bg-light py-4">

<div class="container">
    <h1 class="mb-4 text-center">Contact Form</h1>

    <!-- Display success message -->
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- Contact form -->
    <div class="card p-4 mb-4">
        <form action="{{ route('messages.store') }}" method="POST">
            @csrf

            <div class="mb-3">
               <label for="name" class="form-label">Name</label>
               <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
               @error('name')
                  <div class="text-danger">{{ $message }}</div>
              @enderror
          </div>

            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
              @error('email')
                 <div class="text-danger">{{ $message }}</div>
              @enderror
          </div>

            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea name="message" id="message" rows="4" class="form-control" required>{{ old('message') }}</textarea>
              @error('message')
                 <div class="text-danger">{{ $message }}</div>
             @enderror
         </div>

            <button type="submit" class="btn btn-primary">Send</button>
        </form>
    </div>

    <!-- List of messages -->
    <h2 class="mb-3">Submitted Messages</h2>

    @if($messages->count())
        <table class="table table-bordered bg-white">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                @foreach($messages as $msg)
                    <tr>
                        <td>{{ $msg->name }}</td>
                        <td>{{ $msg->email }}</td>
                        <td>{{ $msg->message }}</td>
                        <td>{{ $msg->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No messages yet.</p>
    @endif
</div>

</body>
</html>
