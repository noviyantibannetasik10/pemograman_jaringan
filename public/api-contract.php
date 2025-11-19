<style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background: linear-gradient(135deg, #52595D, #52595D);
        color: #333;
        padding: 40px;
    }

    h1 {
        text-align: center;
        color: #040720;
        margin-bottom: 30px;
        font-size: 2.2em;
        letter-spacing: 1px;
        text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }

    table {
        border-collapse: collapse;
        width: 90%;
        margin: 0 auto;
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        background: #FFFFF7;
        border-radius: 10px;
        overflow: hidden;
        font-size: 1em;
    }

    table th, table td {
        padding: 14px 18px;
        text-align: left;
        border-bottom: 1px solid #ddd;
    }

    table tr:first-child {
        background-color: #151B54;
        color: white;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    table tr:hover {
        background-color: #98AFC7;
        transition: background 0.2s ease-in-out;
    }

    td {
        vertical-align: center;
    }
</style>

<h1>API Contract</h1>
<table border="0">
    <tr>
        <th>Endpoint</th>
        <th>Method</th>
        <th>Autentikasi</th>
        <th>Params / Body</th>
        <th>Respon</th>
    </tr>

    <!-- HEALTH CHECK -->
    <tr>
        <td>/api/v1/health</td>
        <td>GET</td>
        <td>-</td>
        <td>-</td>
        <td>{status: "ok"}</td>
    </tr>

    <!-- API CONTRACT -->
    <tr>
        <td>/api/v1/contract</td>
        <td>GET</td>
        <td>-</td>
        <td>-</td>
        <td>{contract}</td>
    </tr>
    <!-- AUTH LOGIN -->
    <tr>
        <td>/api/v1/auth/login</td>
        <td>POST</td>
        <td>-</td>
        <td>{email, password}</td>
        <td>{token}</td>
    </tr>
    <!-- GET ALL USERS -->
    <tr>
        <td>/api/v1/users</td>
        <td>GET</td>
        <td>Bearer</td>
        <td>page, per_page</td>
        <td>Meta{...}, Data{...}</td>
    </tr>
    <!-- GET USER BY ID -->
    <tr>
        <td>/api/v1/users/{id}</td>
        <td>GET</td>
        <td>Bearer</td>
        <td>{id}</td>
        <td>{id, name, email, role, ...}</td>
    </tr>
    <!-- CREATE USER -->
    <tr>
        <td>/api/v1/users</td>
        <td>POST</td>
        <td>Bearer (admin)</td>
        <td>{name, email, password, role}</td>
        <td>Created (201)</td>
    </tr>
    <!-- UPDATE USER -->
    <tr>
        <td>/api/v1/users/{id}</td>
        <td>PUT</td>
        <td>Bearer (admin)</td>
        <td>{name?, email?, password?, role?}</td>
        <td>Updated (200)</td>
    </tr>
    <!-- DELETE USER -->
    <tr>
        <td>/api/v1/users/{id}</td>
        <td>DELETE</td>
        <td>Bearer (admin)</td>
        <td>{id}</td>
        <td>Deleted (200)</td>
    </tr>
    <!-- FILE UPLOAD -->
    <tr>
        <td>/api/v1/upload</td>
        <td>POST</td>
        <td>Bearer</td>
        <td>{file}</td>
        <td>{filename, url}</td>
    </tr>
    <!-- API VERSION -->
    <tr>
        <td>/api/v1/version</td>
        <td>GET</td>
        <td>-</td>
        <td>-</td>
        <td>{version}</td>
    </tr>

</table>
