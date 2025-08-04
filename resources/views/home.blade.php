<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="ie=edge">
<title>Social Media</title>
</head>
<body>
    <h1> Welcome to the Home Page</h1>

    @auth

        <p>Congrats you are logged in as {{ auth()->user()->name }}.</p>
        <form action="/logout" method="POST">
            @csrf
            <button>Logout</button>
        </form>

        <div style="border: 3px solid black; padding: 20px; margin: 20px;">
            <h2>Create a Post</h2>
            <form action="/create-post" method="POST">
                @csrf
                <label for="title">Title:</label>
                <input type="text" id="title" name="title" placeholder="Enter post title">
                <br>
                <label for="body">Body:</label>
                <textarea id="body" name="body" placeholder="Enter post body"></textarea>
                <br>
                <button type="submit">Create Post</button>
            </form>
        </div>

        <div style="border: 3px solid black; padding: 20px; margin: 20px;">
            <h2>All Posts</h2>

            @if($posts->isEmpty())
                <p>You have not created any posts yet.</p>
            @else
                <ul>
                    @foreach($posts as $post)
                        <li>
                            <strong>{{ $post->title }} by {{$post->user->name}}</strong><br>
                            {{ $post->body }}<br>
                            <small>Posted on {{ $post->created_at->format('Y-m-d H:i') }}</small>
                            <p><a href="/edit-post/{{ $post->id }}">Edit</a></p>
                            <form action="/delete-post/{{ $post->id }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color: red; background: none; border: none; cursor: pointer;">Delete</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

    @else

        <div style="border: 3px solid black; padding: 20px; margin: 20px;">
            <h2>Register</h2>
            <form action="/register" method="POST">
                @csrf
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" placeholder="Enter your name" >
                <br>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" placeholder="Enter your email" >
                <br>
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" >
                <br>
                <button>Register</button>
            </form>
        </div>

        <div style="border: 3px solid black; padding: 20px; margin: 20px;">
            <h2>Login</h2>
            <form action="/login" method="POST">
                @csrf
                <label for="loginname">Name:</label>
                <input type="text" id="loginname" name="loginname" placeholder="Enter your name" >
                <br>
                <label for="loginpassword">Password:</label>
                <input type="password" id="loginpassword" name="loginpassword" placeholder="Enter your password" >
                <br>
                <button>Login</button>
            </form>
        </div>
    @endauth

</body>
</html>