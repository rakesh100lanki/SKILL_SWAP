<?php
include_once 'header.php';
?>
<div id="security-section" class="content-section">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">IP Address Management</h6>
            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#blockIpModal">
                <i class="fas fa-ban me-1"></i>Block IP Address
            </button>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" placeholder="Search IP address...">
                </div>
                <div class="col-md-6">
                    <select class="form-select">
                        <option>All Status</option>
                        <option>Blocked</option>
                        <option>Suspicious</option>
                        <option>Whitelisted</option>
                    </select>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>IP Address</th>
                            <th>Country</th>
                            <th>Status</th>
                            <th>Reason</th>
                            <th>Blocked Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>192.168.1.100</td>
                            <td>United States</td>
                            <td><span class="badge bg-danger">Blocked</span></td>
                            <td>Suspicious Activity</td>
                            <td>2025-01-08</td>
                            <td>
                                <button class="btn btn-sm btn-outline-success me-1"><i class="fas fa-unlock"></i></button>
                                <button class="btn btn-sm btn-outline-info me-1"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                            </td>
                        </tr>
                        <tr>
                            <td>203.45.67.89</td>
                            <td>Canada</td>
                            <td><span class="badge bg-warning">Suspicious</span></td>
                            <td>Multiple Failed Logins</td>
                            <td>2025-01-07</td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger me-1"><i class="fas fa-ban"></i></button>
                                <button class="btn btn-sm btn-outline-info me-1"><i class="fas fa-eye"></i></button>
                                <button class="btn btn-sm btn-outline-success"><i class="fas fa-check"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
