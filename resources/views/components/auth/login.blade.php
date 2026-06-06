<x-auth-layout>
    <form action="/login" method="post">
        @csrf
        </div>
        <div class="form-group">
            <input type="text" name="email" placeholder="Email" class="form-control">
        </div>
        <div class="form-group">
            <input type="text" name="password" placeholder="Password" class="form-control">
        </div>
        <button type="sumbit" class="btn btn-primary">Login</button>
    </form>
</x-auth-layout>