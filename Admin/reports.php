<?php
include_once 'header.php';
// handel.php
// This file contains the content for the Handle Reports section.
?>
<div id="reports-section" class="content-section">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">User Reports Management</h6>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4">
                    <select class="form-select">
                        <option>All Reports</option>
                        <option>Pending</option>
                        <option>In Review</option>
                        <option>Resolved</option>
                        <option>Dismissed</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <select class="form-select">
                        <option>All Priority</option>
                        <option>High</option>
                        <option>Medium</option>
                        <option>Low</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control" placeholder="Search reports...">
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Report ID</th>
                            <th>Reporter</th>
                            <th>Reported User</th>
                            <th>Reason</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>#R001</td>
                            <td>Alice Brown</td>
                            <td>Bob Wilson</td>
                            <td>Inappropriate Behavior</td>
                            <td><span class="badge bg-danger">High</span></td>
                            <td><span class="badge bg-warning">Pending</span></td>
                            <td>2025-01-08</td>
                            <td>
                                <button class="btn btn-sm btn-outline-info me-1"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-outline-success me-1"><i class="fas fa-check"></i></button>
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>#R002</td>
                            <td>Tom Davis</td>
                            <td>Emma Johnson</td>
                            <td>Spam/Scam</td>
                            <td><span class="badge bg-warning">Medium</span></td>
                            <td><span class="badge bg-info">In Review</span></td>
                            <td>2025-01-07</td>
                            <td>
                                <button class="btn btn-sm btn-outline-info me-1"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-outline-success me-1"><i class="fas fa-check"></i></button>
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
