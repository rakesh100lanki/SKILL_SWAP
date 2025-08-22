<?php
include_once 'header.php';
// Monitorswa.php
// This file contains the content for the Monitor Swaps section.
?>
<div id="swaps-section" class="content-section">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Monitor Swap Activities</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <select class="form-select">
                        <option>All Status</option>
                        <option>Pending</option>
                        <option>In Progress</option>
                        <option>Completed</option>
                        <option>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="date" class="form-control">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Search by user...">
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Swap ID</th>
                            <th>Participants</th>
                            <th>Skills Exchanged</th>
                            <th>Start Date</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#SW001</td>
                            <td>John Doe ↔ Jane Smith</td>
                            <td>Web Dev ↔ Design</td>
                            <td>2025-01-05</td>
                            <td><span class="badge bg-success">Completed</span></td>
                            <td>
                                <div class="progress">
                                    <div class="progress-bar bg-success" style="width: 100%">100%</div>
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-info me-1"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#SW002</td>
                            <td>Mike Johnson ↔ Sarah Lee</td>
                            <td>Marketing ↔ Photography</td>
                            <td>2025-01-07</td>
                            <td><span class="badge bg-warning">In Progress</span></td>
                            <td>
                                <div class="progress">
                                    <div class="progress-bar bg-warning" style="width: 65%">65%</div>
                                </div>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-info me-1"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-outline-warning"><i class="fas fa-edit"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="assets/assets/js/script.js"></script>
