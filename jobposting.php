<?php include 'sidebar.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Job Postings</title>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', sans-serif;
      background: url('https://picsum.photos/1600/900?blur=4') no-repeat center center/cover;
      min-height: 100vh;
      display: flex;
    }
    .main-content {
      flex-grow: 1;
      padding: 20px;
    }
    .container {
      background: rgba(255,255,255,0.1);
      backdrop-filter: blur(10px);
      border-radius: 20px;
      padding: 20px;
      box-shadow: 0px 4px 15px rgba(0,0,0,0.3);
      animation: fadeIn 1s ease-in-out;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px);}
      to { opacity: 1; transform: translateY(0);}
    }
    h1 { color: #fff; }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }
    th, td {
      padding: 12px;
      text-align: left;
      color: #fff;
    }
    th { background: rgba(0,0,0,0.5); }
    tr:hover { background: rgba(255,255,255,0.1); }
    .status {
      padding: 5px 12px;
      background: #28a745;
      color: #fff;
      border-radius: 20px;
      font-size: 12px;
      font-weight: bold;
    }
    .btn {
      padding: 10px 18px;
      border-radius: 10px;
      border: none;
      cursor: pointer;
      font-weight: bold;
    }
    .btn-primary {
      background: #007bff;
      color: white;
    }
    .btn-primary:hover { background: #0056b3; }
    .modal {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100%; height: 100%;
      background: rgba(0,0,0,0.7);
      justify-content: center;
      align-items: center;
    }
    .modal-content {
      background: rgba(255,255,255,0.9);
      padding: 20px;
      border-radius: 15px;
      width: 500px;
      max-width: 90%;
    }
    .close {
      float: right;
      font-size: 22px;
      cursor: pointer;
      color: red;
    }
  </style>
</head>
<body>
  <!-- Sidebar included -->

  <div class="main-content">
    <!-- Job Posting Page ko ek unique ID diya gaya hai -->
    <div id="jobpostings" class="container" style="display:none;">
      <div class="top-bar" style="display:flex;justify-content:space-between;align-items:center;">
        <h1><i class="fa-solid fa-briefcase"></i> Job Postings</h1>
        <div>
          <input type="file" id="bgUpload" class="upload-bg">
          <button class="btn btn-primary" onclick="openModal()">
            <i class="fa-solid fa-plus"></i> Job Posting
          </button>
        </div>
      </div>
      <table>
        <thead>
          <tr>
            <th>Job Posting</th>
            <th>Department</th>
            <th>Location</th>
            <th>Created By</th>
            <th>Applicants</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>IT Manager</td>
            <td>IT</td>
            <td>Toronto, Canada</td>
            <td>James Thompson</td>
            <td>8</td>
            <td><span class="status">Live</span></td>
          </tr>
          <tr>
            <td>Sales Executive</td>
            <td>Sales</td>
            <td>Vancouver, Canada</td>
            <td>Anaïs Martin</td>
            <td>5</td>
            <td><span class="status">Live</span></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal -->
  <div id="jobModal" class="modal">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <h2><i class="fa-solid fa-file-alt"></i> Add Job Description</h2>
      <form>
        <input type="text" placeholder="Job Title" required><br><br>
        <input type="text" pl
