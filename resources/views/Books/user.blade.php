<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>User Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<style>
  body{
    /* background:  #cd9aff; */
    background: url("https://i.pinimg.com/736x/dc/5c/71/dc5c71d5913b2ca2b12b993a355c136a.jpg");
    background-attachment: fixed;
    background-repeat: no-repeat;
    background-size: cover;
  }
</style>
<body>
<div class="container my-5">
    <h2 class="mb-4 text-white">User Dashboard</h2>
    
    <!-- Add User Button -->
    <button class="btn btn-primary mb-3" 
            data-bs-toggle="modal" 
            data-bs-target="#addModal">
           <i class="bi bi-plus-lg"></i> 
                   Add User
    </button>
    
    @if(session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <!-- User Table -->
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Books Borrowed</th>
                <th>Books Bought</th>
                <th>overdue</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

          @foreach($dashboard as $dash)
            <tr>
                <td>{{ $dash->id }}</td>
                
                {{-- <td>
                  <img src="{{ asset($dash->img) }}" class="rounded-circle"  alt="book error">
                </td> --}}

                 <td>
                  {{-- @if($dash->img) --}}
                    <img src="{{ asset('uploads/'.$dash->img) }}" 
                          width="45"
                          height="45"
                          class="rounded-circle" 
                          alt="Profile">
                  {{-- @else
                    N/A
                  @endif --}}
                </td>

                <td>{{ $dash->name }}</td>
                <td>{{ $dash->books_borrowed }}</td>
                <td>{{ $dash->books_bought }}</td>
                <td>{{ $dash->overdue }}</td>
                             <td>
                    <!-- Edit Button triggers modal -->
                    <button class="btn btn-sm btn-warning me-1" 
                            data-bs-toggle="modal" 
                            data-bs-target="#editModal{{ $dash->id }}">
                            <i class="bi bi-pencil"></i>
                                Edit
                    </button>
                    <!-- Delete Button triggers modal for confirmation -->
                    <button class="btn btn-sm btn-danger" 
                            data-bs-toggle="modal" 
                            data-bs-target="#deleteModal{{ $dash->id }}">
                            <i class="bi bi-trash"></i>
                                 Delete
                    </button>
                </td>
            </tr>
           {{-- @endforeach
        </tbody>
    </table> --}}
</div>

{{-- Edit model --}}
<div class="modal fade" id="editModal{{ $dash->id }}" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
     
      <div class="modal-header">
        <h5 class="modal-title" id="userModalLabel">Edit User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
   
      </div>
      <div class="modal-body">
       
        <form action="{{ route('update', $dash->id) }}" method="POST" enctype="multipart/form-data">
          @csrf
          @method('PUT')

          <div class="mb-3">
            <label for="userName" class="form-label">Name</label>
            <input type="text" class="form-control" name="name" id="userName" placeholder="Name" 
                    value="{{ $dash->name }}">
          </div>

            <div class="mb-3">
            <label for="userImg" class="form-label">Image URL</label>
            <input type="file" class="form-control" name="img" id="userImg" placeholder="Profile image URL" 
            value="{{ $dash->img }}">
          </div>
          
          <div class="mb-3">
            <label for="booksBorrowed" class="form-label">Books Borrowed</label>
            <input type="number" class="form-control" name="books_borrowed" id="booksBorrowed" 
            value="{{ $dash->books_borrowed }}">
          </div>
         
          <div class="mb-3">
            <label for="booksBought" class="form-label">Books Bought</label>
            <input type="number" class="form-control" name="books_bought" id="booksBought" 
            value="{{ $dash->books_bought }}">
          </div>
         
          <div class="mb-3">
            <label for="overdue" class="form-label">Overdue</label>
            <input type="number" class="form-control" name="overdue" id="overdue" required
            value="{{ $dash->overdue }}">
          </div>
          
          <button type="submit" class="btn btn-success w-100" d>Save change</button>
       
        </form>
      </div>
    </div>
  </div>
</div>
 {{-- @endforeach
        </tbody>
    </table> --}}

<!-- Delete Modal -->
  <div class="modal fade" id="deleteModal{{ $dash->id }}" tabindex="-1">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
       
        <form action="{{ route('delete', $dash->id) }}" method="POST">
            @csrf
            @method('DELETE')
       
            <div class="modal-header">
              <h5 class="modal-title" id="deleteModalLabel">Confirm Delete</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
      
            <div class="modal-body f-4">
               Are you sure you want to delete this user? 🗑️
            </div>
            
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <button type="submit" class="btn btn-danger" data-bs-dismiss="modal">Delete</button>
          
            </div>

               @if(session('message'))
                  <div class="alert alert-success" id="successMessageDelete">
                    {{ session('message') }}
                  </div>
               @endif
         </form>

      </div>
    </div>
  </div>
  <!-- Delete Modal -->

 @endforeach
</tbody>
</table>


<!-- Add User Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
     
      <div class="modal-header">
        <h5 class="modal-title" id="userModalLabel">Add User</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
   
      </div>
      <div class="modal-body">
       
        <form action="{{ route('dashboard.store') }}" method="POST" enctype="multipart/form-data">
          @csrf
          {{-- @method('PUT') --}}
        
            <div class="mb-3">
              <label for="userName" class="form-label">Name</label>
              <input type="text" class="form-control" name="name" id="userName" placeholder="Name" required>
            </div>
        
          <div class="mb-3">
            <label for="userImg" class="form-label">Image URL</label>
            <input type="file" class="form-control" name="img" id="userImg" required>
          </div>
          
          <div class="mb-3">
            <label for="booksBorrowed" class="form-label">Books Borrowed</label>
            <input type="number" class="form-control" name="books_borrowed" id="booksBorrowed" required>
          </div>
         
          <div class="mb-3">
            <label for="booksBought" class="form-label">Books Bought</label>
            <input type="number" class="form-control" name="books_bought" id="booksBought" required>
          </div>
         
          <div class="mb-3">
            <label for="overdue" class="form-label">Overdue</label>
            <input type="number" class="form-control" name="overdue" id="overdue" required>
          </div>
          
          <button type="submit" class="btn btn-success w-100" data-bs-dismiss="modal">Save</button>
       
        </form>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
