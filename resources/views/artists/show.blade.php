@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Artists List</h2>

        <a href="{{ route('artists.create') }}" class="btn btn-primary mb-3">
            Add Artist
        </a>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Gender</th>
                    <th>Contact</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($artists as $artist)
                    <tr>
                        <td>{{ $artist->name }}</td>
                        <td>{{ $artist->age }}</td>
                        <td>{{ $artist->gender }}</td>
                        <td>{{ $artist->contact }}</td>
                        <td>{{ $artist->current_status }}</td>
                        <td>
                            <a href="{{ route('artists.show', $artist->id) }}" class="btn btn-info btn-sm">View</a>
                            <a href="{{ route('artists.edit', $artist->id) }}" class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('artists.destroy', $artist->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No artists found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{ $artists->links() }}

    </div>
@endsection