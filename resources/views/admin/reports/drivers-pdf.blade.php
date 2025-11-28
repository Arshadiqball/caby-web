<!DOCTYPE html>
<html>
<head>
    <title>Driver Reports</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
<h1>Driver Reports</h1>
<table>
    <thead>
    <tr>
        <th>Sl No.</th>
        <th>Driver ID</th>
        <th>Company</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Gender</th>
        <th>Date of Birth</th>
        <th>Wallet Amount</th>
        <th>Registered On</th>
        <th>Vehicle Type</th>
        <th>Vehicle Make</th>
        <th>Vehicle Model</th>
        <th>Licence Number</th>
        <th>License Expiry Date</th>
        <th>RTA Permit Number</th>
        <th>RTA Permit Expiry Date</th>
        <th>Emirates ID Number</th>
        <th>Emirates ID Expiry Date</th>
        <th>Ownership Certificate Number</th>
        <th>Ownership Certificate Expiry Date</th>
    </tr>
    </thead>
    <tbody>
    @foreach($drivers as $index => $user)
        <td>
            <td> {{ ($index+1) }} </td>
            <td> {{ $user->user_code }} </td>
            <td> {{ $user->driverCompany->company_name ?? 'N/A' }} </td>
            <td> {{ $user->name }} </td>
            <td> {{ $user->email }} </td>
            <td> {{ $user->dial_code." ".$user->phone }} </td>
            <td> {{ $user->gender_text }} </td>
            <td> {{ $user->dob }} </td>
            <td> {{ $user->wallet_amount }} </td>
            <td> {{ $user->format_created_at }} </td>
            <td> {{ $user->driver_details->vehicleType->name ?? 'N/A' }} </td>
            <td> {{ $user->driver_details->vehicleMake->name ?? 'N/A'}} </td>
            <td> {{ $user->driver_details->vehicleModel->name?? 'N/A'}} </td>
            <td> {{ $user->driver_details->driving_licence_number ?? 'N/A'}} </td>
            <td> {{ $user->driver_details->driving_licence_expiry_date ?? 'N/A' }} </td>
            <td> {{ $user->driver_details->rta_permit_number?? 'N/A' }} </td>
            <td> {{ $user->driver_details->rta_permit_expiry_date?? 'N/A' }} </td>
            <td> {{ $user->driver_details->emirates_id_number?? 'N/A' }} </td>
            <td> {{ $user->driver_details->emirates_id_expiry_date?? 'N/A'}} </td>
            <td> {{ $user->driver_details->ownership_certifcate_number?? 'N/A'}} </td>
            <td> {{ $user->driver_details->ownership_certifcate_expiry_date?? 'N/A'}} </td>
        </tr>
    @endforeach
    </tbody>
</table>
</body>
</html>
