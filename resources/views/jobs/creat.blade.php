<x-layout>
    <x-slot name="title">Amanah | Create Job</x-slot>
    <form action="/jobs" method="POST">
        @csrf
        <h1> Create Job</h1>
    <label for=""> Name</label>
    <input type="text" name="name"><br>
    <label for=""> Role</label>
    <input type="text" name="role"> <br>
    <input type="submit">
    </form>

    </x-layout>
