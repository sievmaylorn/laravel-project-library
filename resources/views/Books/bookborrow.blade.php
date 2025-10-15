<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Book Borrow Management</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">

<div class="container">
  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <h3 class="mb-0">📚 Book Borrow Records</h3>
      <!-- Add Button -->
      <button class="btn btn-light text-primary fw-bold" 
              data-bs-toggle="modal" 
              data-bs-target="#addModal">
        + Add Borrow
      </button>
    </div>
    
    @if(session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
  
    <div class="card-body p-4">
      <!-- Table -->
      <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
          <thead class="table-dark">
            <tr>
              <th>Borrow ID</th>
              <th>User ID</th>
              <th>Book ID</th>
              <th>Borrow Date</th>
              <th>Due Date</th>
              <th>Return Date</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
         
            @foreach($borrows as $borrow)
              <tr>
                <td>{{ $borrow->id }}</td>
                <td>{{ $borrow->user_id }}</td>
                <td>{{ $borrow->book_id }}</td>
                <td>{{ $borrow->borrow_date }}</td>
                <td>{{ $borrow->due_date }}</td>
                <td>{{ $borrow->return_date ?? 'Not Returned' }}</td>
                <td>
                
                  <span class="badge 
                        @if($borrow->status == 'Borrowed') bg-warning 
                        @elseif($borrow->status == 'Returned') bg-success 
                        @else bg-danger @endif">
                        {{ $borrow->status }}
                  </span>
             
                </td>
                <td>
                  <!-- Edit Button -->
                  <button class="btn btn-sm btn-warning" 
                          data-bs-toggle="modal" 
                          data-bs-target="#editModal{{ $borrow->id }}">
                    <i class="bi bi-pencil"></i> 
                      Edit
                  </button>

                  <!-- Delete Button -->
                  <form action="{{ route('bookborrow.destroy', $borrow->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                      <i class="bi bi-trash"></i> 
                          Delete
                    </button>
                  </form>
                </td>
              </tr>

              <!-- Edit Modal -->
              <div class="modal fade" id="editModal{{ $borrow->id }}" tabindex="-1">
                <div class="modal-dialog">
                  <div class="modal-content">
                    <form action="{{ route('bookborrow.update', $borrow->id) }}" method="POST">
                      @csrf
                      @method('PUT')
                      <div class="modal-header bg-warning text-white">
                        <h5 class="modal-title">Edit Borrow Record</h5>
                        <button type="submit" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        <div class="mb-3">
                          <label>User ID</label>
                          <input type="number" name="user_id" class="form-control" value="{{ $borrow->user_id }}">
                        </div>
                        <div class="mb-3">
                          <label>Book ID</label>
                          <input type="number" name="book_id" class="form-control" value="{{ $borrow->book_id }}">
                        </div>
                        <div class="mb-3">
                          <label>Borrow Date</label>
                          <input type="date" name="borrow_date" class="form-control" value="{{ $borrow->borrow_date }}">
                        </div>
                        <div class="mb-3">
                          <label>Due Date</label>
                          <input type="date" name="due_date" class="form-control" value="{{ $borrow->due_date }}">
                        </div>
                        <div class="mb-3">
                          <label>Return Date</label>
                          <input type="date" name="return_date" class="form-control" value="{{ $borrow->return_date }}">
                        </div>
                        <div class="mb-3">
                          <label>Status</label>
                          <select name="status" class="form-select">
                            <option value="Borrowed" {{ $borrow->status == 'Borrowed' ? 'selected' : '' }}>Borrowed</option>
                            <option value="Returned" {{ $borrow->status == 'Returned' ? 'selected' : '' }}>Returned</option>
                            <option value="Overdue" {{ $borrow->status == 'Overdue' ? 'selected' : '' }}>Overdue</option>
                          </select>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" class="btn btn-warning">Update</button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>

            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
    
      <form action="{{ route('bookborrow.store') }}" method="POST">
        @csrf
       
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Add New Borrow Record</h5>
          <button type="submit" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
        
          <div class="mb-3">
            <label>User ID</label>
            <input type="number" name="user_id" class="form-control" required>
          </div>
          
          <div class="mb-3">
            <label>Book ID</label>
            <input type="number" name="book_id" class="form-control" required>
          </div>
         
          <div class="mb-3">
            <label>Borrow Date</label>
            <input type="date" name="borrow_date" class="form-control" required>
          </div>
         
          <div class="mb-3">
            <label>Due Date</label>
            <input type="date" name="due_date" class="form-control" required>
          </div>
         
          <div class="mb-3">
            <label>Return Date</label>
            <input type="date" name="return_date" class="form-control">
          </div>
          
          <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-select">
              <option value="Borrowed">Borrowed</option>
              <option value="Returned">Returned</option>
              <option value="Overdue">Overdue</option>
            </select>
          </div>
        </div>
       
        <div class="modal-footer">
          <button type="submit" class="btn btn-success">Save</button>
        </div>
       
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.js"></script>
</body>
</html>
