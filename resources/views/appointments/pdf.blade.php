<!DOCTYPE html>
<html>
<head>

    <title>Appointments PDF</title>

    <style>

        body {
            font-family: Arial, sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

    </style>

</head>

<body>

    <h2>Appointments Report</h2>

    <table>

        <thead>

            <tr>

                <th>Customer</th>
                <th>Service</th>
                <th>Date</th>
                <th>Time</th>
                <th>Status</th>

            </tr>

        </thead>

        <tbody>

            @foreach($appointments as $appointment)

                <tr>

                    <td>{{ $appointment->customer_name }}</td>

                    <td>{{ $appointment->service->service_name }}</td>

                    <td>{{ $appointment->appointment_date }}</td>

                    <td>{{ $appointment->appointment_time }}</td>

                    <td>{{ $appointment->status }}</td>

                </tr>

            @endforeach

        </tbody>

    </table>

</body>
</html>