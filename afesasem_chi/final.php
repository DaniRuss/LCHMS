
  <style>
    .container.mt-5 {
      display: flex;
      align-items: center;
      justify-content: center;
      padding-left: 250px !important;
      overflow-y: visible;
    }
    
    .letter {
      font-family: Arial, sans-serif;
      line-height: 1.6;
    }
    .content {
      margin-top: 20px;
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <div class="card" style="width: 100%;">
      <div class="card-body">
        <?php
        // PHP code to handle form submission and database insertion
        $isFormSubmitted = false;
        $submittedData = [];

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $servername = "localhost";
            $username = "root";
            $password = "";
            $database = "registral";

            // Create connection
            $conn = new mysqli($servername, $username, $password, $database);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Set charset to UTF-8
            $conn->set_charset("utf8mb4");

            // Retrieve form data
            $Amaelcah = $conn->real_escape_string($_POST['Amaelcah']);
            $Wereda = $conn->real_escape_string($_POST['Wereda']);
            $House_No = $conn->real_escape_string($_POST['House_No']);
            $Page_No = $conn->real_escape_string($_POST['Page_No']);
            $Masreaj = $conn->real_escape_string($_POST['Masreaj']);
            $Total_Page = $conn->real_escape_string($_POST['Total_Page']);
            $State = $conn->real_escape_string($_POST['State']);
            $Date = $conn->real_escape_string($_POST['Date']);

            // Insert data into the database
            $sql = "INSERT INTO metria (Amaelcah, Wereda, House_No, Page_No, Masreaj, Total_Page, State, Date)
                    VALUES ('$Amaelcah', '$Wereda', '$House_No', '$Page_No', '$Masreaj', '$Total_Page', '$State', '$Date')";

            if ($conn->query($sql) === TRUE) {
                $isFormSubmitted = true;
                $submittedData = [
                    'Amaelcah' => $Amaelcah,
                    'Wereda' => $Wereda,
                    'House_No' => $House_No,
                    'Page_No' => $Page_No,
                    'Masreaj' => $Masreaj,
                    'Total_Page' => $Total_Page,
                    'State' => $State,
                    'Date' => $Date,
                ];
            } else {
                echo "<div class='alert alert-danger'>Error: " . $sql . "<br>" . $conn->error . "</div>";
            }

            $conn->close();
        }
        ?>

        <?php if (!$isFormSubmitted): ?>
          <form method="POST" action="">
            <div class="form-row">
              <div class="form-group col-md-6">
                <label for="inputEmail4">አመልካች</label>
                <input type="text" class="form-control" id="inputEmail4" name="Amaelcah" placeholder="Enter Amaelcah" required>
              </div>
            </div>
            <div class="form-group">
              <label for="inputAddress">ወረዳ</label>
              <input type="text" class="form-control" id="inputAddress" name="Wereda" placeholder="Enter Wereda" required>
            </div>
            <div class="form-group">
              <label for="inputAddress2">የ ቤት ቁጥር</label>
              <input type="text" class="form-control" id="inputAddress2" name="House_No" placeholder="Enter House No" required>
            </div>
            <div class="form-row">
              <div class="form-group col-md-4">
                <label for="inputCity1">የፔጅ ቁጥር</label>
                <input type="text" class="form-control" id="inputCity1" name="Page_No" placeholder="Enter Page No" required>
              </div>
              <div class="form-group col-md-4">
                <label for="inputCity2">ማስረጃ</label>
                <input type="text" class="form-control" id="inputCity2" name="Masreaj" placeholder="Enter Masreaj" required>
              </div>
              <div class="form-group col-md-4">
                <label for="inputCity3">አጠቃላይ የፔጅ ቡዛት</label>
                <input type="text" class="form-control" id="inputCity3" name="Total_Page" placeholder="Enter Total Page" required>
              </div>
              <!-- <div class="form-group col-md-4">
                <label for="inputState">State</label>
                <select id="inputState" class="form-control" name="State" required>
                  <option selected>Choose...</option>
                  <option>...</option>
                </select>
              </div> -->
              <div class="form-group col-md-4">
                <label for="inputZip">ቀን</label>
                <input type="text" class="form-control" id="inputZip" name="Date" placeholder="Enter Date" required>
              </div>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        <?php else: ?>
          
          <div class="letter">
            <div class="content">
              <p>ለ <u><?php echo htmlspecialchars($submittedData['Amaelcah']); ?></u>,</p>
              <p>አዲስ አበባ</p>
              <div class="ok">
                <p>ጉዳዩ፡- <u>ለቀረበብዎት አቤቱታ መልስዎን እንዲያቀርቡ መጥሪያ በድጋሚ ስለመላክ</u></p>
              </div>
              <p>አመልካች አቶ/ወ/ሮ/ወ/ት <?php echo htmlspecialchars($submittedData['Amaelcah']); ?>አድራሻ ክፍለ ከተማ ወረዳ<?php echo htmlspecialchars($submittedData['Wereda']); ?><u></u>የቤ/ቁ</p>
              <p>ነዋሪ የሆኑ ለህዝብ ጥቅም ሲባል የመሬት ይዞታ</p>
              <p>የሚለቀቅበት፣ካሳ የሚከፈልበት እና ተነሽዎች መልሰው የሚቋቋሙበትን ሁኔታ ለመወሰን በወጣው አዋጅ ቁጥር 1161/2011 በሚፈቅደው መሰረት-</p>
              <p>በማለት ቀን 20  ዓ.ም የተጸፈ አቤቱታ አቅርበዋል፡፡</p>
              <p>በዚሁ መሰረት ለአቤቱታው ያለዎትን መልስና ማስረጃ ለ ይዘው እንዲቀርቡ በ ቀን 20 ዓ/ም በነበረው ቀጠሮ</p>
              <p>ይዘው እንዲቀርቡ በ ቀን 2ዐ ዓ/ም መጥርያ የተላከለወ ቢሆንም አልቀረቡም፡፡</p>
              <p>ስለሆነም ቀደም ሲል በተላከልዎት የአመልካች አቤቱታና ማስረጃ መሰረት ለአቤቱታው ያለዎትን</p>
              <p>መልስ እና ማስረጃችሁን ለ ቀን 2ዐ ዓ/ም በ ሰዓት ለመሬት ይዞታ</p>
              <p>ማስለቀቅና ካሳ ጉዳዮች አቤቱታ ሰሚ ጉባዔ እንዲያቀርቡ በድጋሚ መጥሪያ ተልኮልዎታል፡፡</p>
              <p>ከላይ በተመለከተው ቀጠሮ ቀን ሳይቀርቡ ሲቀሩ አቤቱታው በሌሉበት ተመርምሮ የሚወሰን መሆኑን</p>
              <p>እንገልፃለን፡፡</p>
              
              <ul>
                <li><strong>Wereda:</strong> <?php echo htmlspecialchars($submittedData['Wereda']); ?></li>
                <li><strong>House No:</strong> <?php echo htmlspecialchars($submittedData['House_No']); ?></li>
                <li><strong>Page No:</strong> <?php echo htmlspecialchars($submittedData['Page_No']); ?></li>
                <li><strong>Masreaj:</strong> <?php echo htmlspecialchars($submittedData['Masreaj']); ?></li>
                <li><strong>Total Page:</strong> <?php echo htmlspecialchars($submittedData['Total_Page']); ?></li>
                <li><strong>State:</strong> <?php echo htmlspecialchars($submittedData['State']); ?></li>
                <li><strong>Date:</strong> <?php echo htmlspecialchars($submittedData['Date']); ?></li>
              </ul>
              <p>Thank you for providing the necessary information. If you have any further questions, please feel free to contact us.</p>
              <p>Best regards,</p>
              <p>Your Name</p>
            </div>
            <div class="content">
              <button onclick="window.print()" class="btn btn-secondary mt-3">Print</button>
              <button onclick="window.history.back()" class="btn btn-primary mt-3 ml-2">Go Back</button>
            </div>
          </div>
          
        <?php endif; ?>
      </div>
    </div>
  </div>
 
  
</body>
</html>
