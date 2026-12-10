
<!DOCTYPE html>
<html>
<head>
    <title>Barangay Calatagan Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #7e8388;
            color: #173451;
        }

        nav {
            background: white;
            padding: 18px;
            border-bottom: 1px solid #ddd;
        }

        nav a {
            margin-right: 25px;
            color: #6e859d;
            text-decoration: none;
            cursor: pointer;
        }
 
        nav a:hover { color: #138b83; }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 15px;
        }

        .card, .section {
            background: white;
            padding: 22px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .number {
            font-size: 30px;
            font-weight: bold;
            margin-top: 10px;
        }

        button {
            background: #138b83;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin: 4px;
        }

        button:hover { background: #0d6f69; }

        .delete { background: #dc4545; }
        .edit { background: #315f91; }

        input, select {
            padding: 10px;
            margin: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th { background: #f1f5f9; }

        .page { display: none; }
        .active { display: block; }

        @media(max-width:700px) {
            .cards { grid-template-columns: 1fr; }
            nav a { display: inline-block; margin: 6px; }
            .section { overflow-x: auto; }
        }
    </style>
</head>

<body>

<nav>
    <strong>BARANGAY CALATAGAN</strong>
    <br><br>
    <a onclick="showPage('home')">Home</a>
    <a onclick="showPage('beneficiaries')">Beneficiaries</a>
    <a onclick="showPage('households')">Households</a>
    <a onclick="showPage('assistance')">Assistance Records</a>
    <a onclick="showPage('reports')">Reports</a>
   
    <form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="nav-btn">Log Out</button>
</form>
</nav>

<div class="container">

    <!-- HOME -->
    <div id="home" class="page active">
        <div class="card">
            <h2>Dashboard</h2>
            <p>Welcome, System Administrator!</p>
            <p>Barangay Calatagan Social Welfare Assistance Management System</p>
        </div>

        <div class="cards">
            <div class="card">
                <h3>Total Beneficiaries</h3>
                <div class="number" id="totalBeneficiaries">0</div>
            </div>

            <div class="card">
                <h3>Total Households</h3>
                <div class="number" id="totalHouseholds">0</div>
            </div>

            <div class="card">
                <h3>Assistance Records</h3>
                <div class="number" id="totalAssistance">0</div>
            </div>
        </div>

        <div class="card">
            <h3>Types of Social Welfare Assistance</h3>
            <ul>
                <li>Financial Assistance</li>
                <li>Medical Assistance</li>
                <li>Burial Assistance</li>
                <li>Educational Assistance</li>
                <li>In-kind Assistance</li>
            </ul>
        </div>

        <div class="card">
            <h3>System Information</h3>
            <p>This system helps the Barangay Social Welfare Unit organize
            beneficiary information and assistance records.</p>
        </div>
    </div>

    <!-- BENEFICIARIES -->
    <div id="beneficiaries" class="page section">
        <h2>Beneficiaries</h2>

        <input id="bName" placeholder="Full Name">
        <input id="bAge" type="number" placeholder="Age">
        <input id="bAddress" placeholder="Address">

        <button onclick="addBeneficiary()">Add Beneficiary</button>

        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="beneficiaryList"></tbody>
        </table>
    </div>

    <!-- HOUSEHOLDS -->
    <div id="households" class="page section">
        <h2>Households</h2>

        <input id="hName" placeholder="Household Head">
        <input id="hAddress" placeholder="Household Address">
        <input id="hMembers" type="number" placeholder="Number of Members">

        <button onclick="addHousehold()">Add Household</button>

        <table>
            <thead>
                <tr>
                    <th>Household Head</th>
                    <th>Address</th>
                    <th>Members</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="householdList"></tbody>
        </table>
    </div>

    <!-- ASSISTANCE -->
    <div id="assistance" class="page section">
        <h2>Assistance Records</h2>

        <input id="aName" placeholder="Beneficiary Name">

        <select id="aType">
            <option value="">Select Assistance Type</option>
            <option>Financial Assistance</option>
            <option>Medical Assistance</option>
            <option>Burial Assistance</option>
            <option>Educational Assistance</option>
            <option>In-kind Assistance</option>
        </select>

        <input id="aDate" type="date">

        <button onclick="addAssistance()">Add Record</button>

        <table>
            <thead>
                <tr>
                    <th>Beneficiary</th>
                    <th>Assistance Type</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="assistanceList"></tbody>
        </table>
    </div>

    <!-- REPORTS -->
    <div id="reports" class="page">
        <div class="section">
            <h2>Reports</h2>
            <p>Total Beneficiaries: <strong id="reportB">0</strong></p>
            <p>Total Households: <strong id="reportH">0</strong></p>
            <p>Total Assistance Records: <strong id="reportA">0</strong></p>

            <button onclick="window.print()">Print Report</button>
        </div>
    </div>

</div>

<script>
    let beneficiaries = JSON.parse(localStorage.getItem('beneficiaries') || '[]');
    let households = JSON.parse(localStorage.getItem('households') || '[]');
    let assistance = JSON.parse(localStorage.getItem('assistance') || '[]');

    function saveData() {
        localStorage.setItem('beneficiaries', JSON.stringify(beneficiaries));
        localStorage.setItem('households', JSON.stringify(households));
        localStorage.setItem('assistance', JSON.stringify(assistance));
        displayData();
    }

    function showPage(page) {
        document.querySelectorAll('.page').forEach(p => {
            p.classList.remove('active');
        });
        document.getElementById(page).classList.add('active');
    }

    function addBeneficiary() {
        let name = document.getElementById('bName').value.trim();
        let age = document.getElementById('bAge').value;
        let address = document.getElementById('bAddress').value.trim();

        if (!name || !age || !address) {
            alert('Please complete all fields.');
            return;
        }

        beneficiaries.push({name, age, address});
        saveData();

        bName.value = '';
        bAge.value = '';
        bAddress.value = '';
    }

    function addHousehold() {
        let name = document.getElementById('hName').value.trim();
        let address = document.getElementById('hAddress').value.trim();
        let members = document.getElementById('hMembers').value;

        if (!name || !address || !members) {
            alert('Please complete all fields.');
            return;
        }

        households.push({name, address, members});
        saveData();

        hName.value = '';
        hAddress.value = '';
        hMembers.value = '';
    }

    function addAssistance() {
        let name = document.getElementById('aName').value.trim();
        let type = document.getElementById('aType').value;
        let date = document.getElementById('aDate').value;

        if (!name || !type || !date) {
            alert('Please complete all fields.');
            return;
        }

        assistance.push({name, type, date});
        saveData();

        aName.value = '';
        aType.value = '';
        aDate.value = '';
    }

    function editItem(type, index) {
        let list = type === 'beneficiaries' ? beneficiaries :
                   type === 'households' ? households : assistance;

        let item = list[index];

        if (type === 'beneficiaries') {
            let name = prompt('Full Name:', item.name);
            if (name === null) return;
            let age = prompt('Age:', item.age);
            if (age === null) return;
            let address = prompt('Address:', item.address);
            if (address === null) return;
            if (!name.trim() || !age.trim() || !address.trim()) return;
            list[index] = {name, age, address};
        }

        if (type === 'households') {
            let name = prompt('Household Head:', item.name);
            if (name === null) return;
            let address = prompt('Address:', item.address);
            if (address === null) return;
            let members = prompt('Number of Members:', item.members);
            if (members === null) return;
            if (!name.trim() || !address.trim() || !members.trim()) return;
            list[index] = {name, address, members};
        }

        if (type === 'assistance') {
            let name = prompt('Beneficiary:', item.name);
            if (name === null) return;
            let assistanceType = prompt('Assistance Type:', item.type);
            if (assistanceType === null) return;
            let date = prompt('Date:', item.date);
            if (date === null) return;
            if (!name.trim() || !assistanceType.trim() || !date.trim()) return;
            list[index] = {name, type: assistanceType, date};
        }

        saveData();
    }

    function deleteItem(type, index) {
        if (!confirm('Are you sure you want to delete this record?')) return;

        if (type === 'beneficiaries') beneficiaries.splice(index, 1);
        if (type === 'households') households.splice(index, 1);
        if (type === 'assistance') assistance.splice(index, 1);

        saveData();
    }

    function displayData() {
        totalBeneficiaries.innerText = beneficiaries.length;
        totalHouseholds.innerText = households.length;
        totalAssistance.innerText = assistance.length;

        reportB.innerText = beneficiaries.length;
        reportH.innerText = households.length;
        reportA.innerText = assistance.length;

        beneficiaryList.innerHTML = beneficiaries.map((b, i) => `
            <tr>
                <td>${escapeHTML(b.name)}</td>
                <td>${escapeHTML(b.age)}</td>
                <td>${escapeHTML(b.address)}</td>
                <td>
                    <button class="edit" onclick="editItem('beneficiaries',${i})">Edit</button>
                    <button class="delete" onclick="deleteItem('beneficiaries',${i})">Delete</button>
                </td>
            </tr>
        `).join('');

        householdList.innerHTML = households.map((h, i) => `
            <tr>
                <td>${escapeHTML(h.name)}</td>
                <td>${escapeHTML(h.address)}</td>
                <td>${escapeHTML(h.members)}</td>
                <td>
                    <button class="edit" onclick="editItem('households',${i})">Edit</button>
                    <button class="delete" onclick="deleteItem('households',${i})">Delete</button>
                </td>
            </tr>
        `).join('');

        assistanceList.innerHTML = assistance.map((a, i) => `
            <tr>
                <td>${escapeHTML(a.name)}</td>
                <td>${escapeHTML(a.type)}</td>
                <td>${escapeHTML(a.date)}</td>
                <td>
                    <button class="edit" onclick="editItem('assistance',${i})">Edit</button>
                    <button class="delete" onclick="deleteItem('assistance',${i})">Delete</button>
                </td>
            </tr>
        `).join('');
    }

    function escapeHTML(value) {
        return String(value).replace(/[&<>"']/g, char => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;'
        })[char]);
    }

    displayData();
</script>

</body>
</html>
