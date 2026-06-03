@extends('layouts.admin')

@section('title', 'Business Users')

@section('content')
    <div class="card">
        <div class="card-body">
            <h4 class="card-title mb-4">Business Users</h4>

            <form method="GET" class="mb-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search by name/email..."
                        value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">Search</button>
                </div>
            </form>

            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div> @endif

          <table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>#</th>
            <th>Name</th>
            <th>Email</th>
            <th>Certificate</th>
            <th>Status</th>
            <th>Updated At</th>
            <th>Change Status</th>
            <th>Details</th> <!-- 👈 New Column -->
        </tr>
    </thead>
    <tbody>
        @foreach($businesses as $key => $user)
            <tr>
                <td>{{ $loop->iteration + ($businesses->currentPage() - 1) * $businesses->perPage() }}</td>
                <td>
                    <a href="{{ route('admin.users.business.show', $user->id) }}">{{ $user->name }}</a>
                </td>
                <td>{{ $user->email }}</td>

                <td>
                    @if(!empty($user->certificate) && file_exists(public_path($user->certificate)))
                        <img src="{{ asset($user->certificate) }}"
                             alt="certificate"
                             width="50px"
                             height="50px"
                             style="cursor: pointer; border-radius: 50%;"
                             onclick="showImage(this)" />
                    @else
                        <span>N/A</span>
                    @endif
                </td>

                <td>
                    <span class="badge bg-{{ $user->status === 'approved' ? 'success' : ($user->status === 'pending' ? 'warning' : 'danger') }}">
                        {{ ucfirst($user->status) }}
                    </span>
                </td>
                <td>{{ $user->updated_at->diffForHumans() }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.users.updateStatus', $user->id) }}">
                        @csrf
                        @method('PUT')
                        <select name="status" class="form-select form-select-sm d-inline-block w-auto"
                                onchange="this.form.submit()">
                            <option value="pending" {{ $user->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ $user->status === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ $user->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </form>
                </td>

                <!-- 👇 Details Button -->
                <td>
                    <a href="{{ route('admin.users.business.details', $user->id) }}" 
                       class="btn btn-sm btn-info">
                        View Details
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>


            <div class="mt-3">
                {{ $businesses->appends(request()->query())->links() }}
            </div>
            
     <div id="imageModal" style="display:none; 
    position: fixed; 
    z-index: 9999; 
    padding-top: 100px; 
    left: 0; 
    top: 0; 
    width: 100%; 
    height: 100%; 
    overflow: auto; 
    background-color: rgba(0,0,0,0.8);">

    <!-- Close button -->
    <span onclick="closeModal()" 
          style="position: absolute; 
                 top: 20px; 
                 right: 35px; 
                 color: white; 
                 font-size: 40px; 
                 font-weight: bold; 
                 cursor: pointer;">&times;</span>

    <!-- Big Image -->
    <img id="modalImage" 
         style="margin: auto; 
                display: block; 
                max-width: 80%; 
                max-height: 80%;" />

    <!-- Download button -->
    <div style="text-align: center; margin-top: 20px;">
        <a id="downloadBtn" 
           href="#" 
           download 
           style="background: #007bff; 
                  color: white; 
                  padding: 10px 20px; 
                  border-radius: 5px; 
                  text-decoration: none; 
                  font-weight: bold;">
            Download
        </a>
    </div>
</div>
        </div>
    </div>
<script>
function showImage(imgElement) {
    var modal = document.getElementById("imageModal");
    var modalImg = document.getElementById("modalImage");
    var downloadBtn = document.getElementById("downloadBtn");

    modal.style.display = "block";
    modalImg.src = imgElement.src;
    downloadBtn.href = imgElement.src; // download ke liye set kar diya
}

function closeModal() {
    document.getElementById("imageModal").style.display = "none";
}
</script>

@endsection