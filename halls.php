<?php include 'header.php'; ?>

<div class="container py-5">
    <h1 class="text-center mb-5 fw-bold">TUF Hostel Halls</h1>
    
    <!-- Hall Filter -->
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="card p-4">
                <h4 class="mb-3">Filter Rooms</h4>
                <div class="row">
                    <div class="col-md-3">
                        <select class="form-select" id="hallSelect">
                            <option value="">All Halls</option>
                            <option value="maryam">Maryam Hall</option>
                            <option value="fatima">Fatima Hall</option>
                            <option value="ayesha">Ayesha Hall</option>
                            <option value="ruquiya">Ruquiya Hall</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="roomType">
                            <option value="">Room Type</option>
                            <option value="2-bed">2 Bed Room</option>
                            <option value="3-bed">3 Bed Room</option>
                            <option value="4-bed">4 Bed Room</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select class="form-select" id="acType">
                            <option value="">AC/Non-AC</option>
                            <option value="ac">AC Room</option>
                            <option value="non-ac">Non-AC Room</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary w-100" onclick="filterRooms()">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Halls Display -->
    <div class="row g-4">
        <!-- Maryam Hall -->
        <div class="col-md-6 hall-card" data-hall="maryam">
            <div class="card h-100">
                <img src="assets/images/maryam-hall.jpg" class="card-img-top" alt="Maryam Hall">
                <div class="card-body">
                    <h3 class="card-title">Maryam Hall</h3>
                    <p class="card-text">Girls Hostel with modern facilities including study room, common room, and 24/7 security.</p>
                    <div class="mb-3">
                        <span class="badge bg-primary me-2">2 Bed Rooms</span>
                        <span class="badge bg-primary me-2">3 Bed Rooms</span>
                        <span class="badge bg-success me-2">AC Available</span>
                    </div>
                    <a href="#maryam-rooms" class="btn btn-outline-primary">View Rooms</a>
                </div>
            </div>
        </div>
        
        <!-- Fatima Hall -->
        <div class="col-md-6 hall-card" data-hall="fatima">
            <div class="card h-100">
                <img src="assets/images/fatima-hall.jpg" class="card-img-top" alt="Fatima Hall">
                <div class="card-body">
                    <h3 class="card-title">Fatima Hall</h3>
                    <p class="card-text">Separate blocks for different programs with attached bathrooms and laundry facility.</p>
                    <div class="mb-3">
                        <span class="badge bg-primary me-2">3 Bed Rooms</span>
                        <span class="badge bg-primary me-2">4 Bed Rooms</span>
                        <span class="badge bg-warning me-2">Non-AC Only</span>
                    </div>
                    <a href="#fatima-rooms" class="btn btn-outline-primary">View Rooms</a>
                </div>
            </div>
        </div>
        
        <!-- Ayesha Hall -->
        <div class="col-md-6 hall-card" data-hall="ayesha">
            <div class="card h-100">
                <img src="assets/images/ayesha-hall.jpg" class="card-img-top" alt="Ayesha Hall">
                <div class="card-body">
                    <h3 class="card-title">Ayesha Hall</h3>
                    <p class="card-text">AC and Non-AC rooms available with gym and sports facilities.</p>
                    <div class="mb-3">
                        <span class="badge bg-primary me-2">2 Bed Rooms</span>
                        <span class="badge bg-primary me-2">AC Available</span>
                        <span class="badge bg-success me-2">WiFi</span>
                    </div>
                    <a href="#ayesha-rooms" class="btn btn-outline-primary">View Rooms</a>
                </div>
            </div>
        </div>
        
        <!-- Ruquiya Hall -->
        <div class="col-md-6 hall-card" data-hall="ruquiya">
            <div class="card h-100">
                <img src="assets/images/ruquiya-hall.jpg" class="card-img-top" alt="Ruquiya Hall">
                <div class="card-body">
                    <h3 class="card-title">Ruquiya Hall</h3>
                    <p class="card-text">Newest hall with premium facilities including cafeteria and reading room.</p>
                    <div class="mb-3">
                        <span class="badge bg-primary me-2">2 Bed Rooms</span>
                        <span class="badge bg-primary me-2">3 Bed Rooms</span>
                        <span class="badge bg-success me-2">AC Available</span>
                    </div>
                    <a href="#ruquiya-rooms" class="btn btn-outline-primary">View Rooms</a>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Room Types Section -->
    <div class="row mt-5">
        <h2 class="text-center mb-4">Room Types</h2>
        
        <div class="col-md-4 mb-4 room-card" data-type="2-bed">
            <div class="card">
                <img src="assets/images/2-bed-room.jpg" class="card-img-top" alt="2 Bed Room">
                <div class="card-body">
                    <h5 class="card-title">2 Bed Room</h5>
                    <p class="card-text">Spacious room for 2 students with study table and cupboard.</p>
                    <p class="fw-bold">Features:</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>Attached Bathroom</li>
                        <li><i class="fas fa-check text-success me-2"></i>Study Table</li>
                        <li><i class="fas fa-check text-success me-2"></i>Cupboard</li>
                    </ul>
                    <p class="h5">PKR 15,000/month</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4 room-card" data-type="3-bed">
            <div class="card">
                <img src="assets/images/3-bed-room.jpg" class="card-img-top" alt="3 Bed Room">
                <div class="card-body">
                    <h5 class="card-title">3 Bed Room</h5>
                    <p class="card-text">Comfortable accommodation for 3 students.</p>
                    <p class="fw-bold">Features:</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>Attached Bathroom</li>
                        <li><i class="fas fa-check text-success me-2"></i>Individual Lockers</li>
                        <li><i class="fas fa-check text-success me-2"></i>WiFi Access</li>
                    </ul>
                    <p class="h5">PKR 12,000/month</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 mb-4 room-card" data-type="4-bed">
            <div class="card">
                <img src="assets/images/4-bed-room.jpg" class="card-img-top" alt="4 Bed Room">
                <div class="card-body">
                    <h5 class="card-title">4 Bed Room</h5>
                    <p class="card-text">Economical option for 4 students with common facilities.</p>
                    <p class="fw-bold">Features:</p>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>Common Bathroom</li>
                        <li><i class="fas fa-check text-success me-2"></i>Study Area</li>
                        <li><i class="fas fa-check text-success me-2"></i>Laundry Access</li>
                    </ul>
                    <p class="h5">PKR 9,000/month</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function filterRooms() {
    const hall = document.getElementById('hallSelect').value;
    const roomType = document.getElementById('roomType').value;
    const acType = document.getElementById('acType').value;
    
    // Filter halls
    document.querySelectorAll('.hall-card').forEach(card => {
        if (!hall || card.dataset.hall === hall) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
    
    // Filter rooms
    document.querySelectorAll('.room-card').forEach(card => {
        if (!roomType || card.dataset.type === roomType) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}
</script>

<?php include 'footer.php'; ?>