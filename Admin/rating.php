<?php
include_once 'header.php'; 
// rating.php
// This file contains the content for the Ratings & Feedback section.
?>
<div id="ratings-section" class="content-section">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Ratings & Feedback</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>John Doe</strong>
                            <div>
                                <span class="text-warning">★★★★★</span>
                                <small class="text-muted">5.0</small>
                            </div>
                        </div>
                        <p class="text-muted small">Excellent web development skills! Very professional and delivered on time.</p>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted">From: Jane Smith</small>
                            <small class="text-muted">2025-01-08</small>
                        </div>
                        <hr>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>Sarah Lee</strong>
                            <div>
                                <span class="text-warning">★★★★☆</span>
                                <small class="text-muted">4.0</small>
                            </div>
                        </div>
                        <p class="text-muted small">Great photography tips and techniques. Could improve communication.</p>
                        <div class="d-flex justify-content-between">
                            <small class="text-muted">From: Mike Johnson</small>
                            <small class="text-muted">2025-01-07</small>
                        </div>
                        <hr>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Rating Statistics</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>5 Stars</span>
                            <span>67%</span>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-success" style="width: 67%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>4 Stars</span>
                            <span>23%</span>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-info" style="width: 23%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>3 Stars</span>
                            <span>7%</span>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-warning" style="width: 7%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>2 Stars</span>
                            <span>2%</span>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-danger" style="width: 2%"></div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between">
                            <span>1 Star</span>
                            <span>1%</span>
                        </div>
                        <div class="progress mb-2">
                            <div class="progress-bar bg-dark" style="width: 1%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
