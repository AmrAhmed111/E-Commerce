<?php
    require_once "../admin/functions/connect.php";

    // Rating Data => Insert Into Database
    if(isset($_POST['rating_data'])) {
        $user_name = $_POST['user_name'];
        $user_rating = $_POST['rating_data'];
        $user_review = $_POST['user_review'];
        
        $inser_review = "INSERT INTO reviews (username, user_rating, user_review)
                            VALUES ('$user_name', '$user_rating', '$user_review')";

        $query = $conn -> query($inser_review);

        if($query) {
            echo "Your Review & Rating Successfully Submitted";
        } else {
            echo "Error: " . $inser_review . "<pre>" . $conn -> error;
        }
    }

    // Action => Select Data From Database
    if(isset($_POST['action'])) {
        $average_rating = 0;
        $total_review = 0;
        $total_user_rating = 0;
        $one_star_review = 0;
        $two_star_review = 0;
        $three_star_review = 0;
        $four_star_review = 0;
        $five_star_review = 0;
        $review_content = [];

        $sel_review = "SELECT * FROM reviews ORDER BY id DESC";
        $query_sel = $conn -> query($sel_review);

        $rows = $query_sel -> fetch_all(MYSQLI_ASSOC);

        foreach($rows as $row) {
            $review_content[] = [
                'user_name'    => $row["username"],
                'user_review'  => $row["user_review"],
                'rating'       => $row["user_rating"],
                'date'     => date('l jS, F Y h:i:s A', strtotime($row["date"])) // Convert and format the timestamp
            ];

            // Count the ratings based on the value
            if ($row["user_rating"] == '5') {
                $five_star_review++;
            } elseif ($row["user_rating"] == '4') {
                $four_star_review++;
            } elseif ($row["user_rating"] == '3') {
                $three_star_review++;
            } elseif ($row["user_rating"] == '2') {
                $two_star_review++;
            } elseif ($row["user_rating"] == '1') {
                $one_star_review++;
            }

            $total_review++;
            $total_user_rating += $row["user_rating"];
        }

        if ($total_review > 0) {
            $average_rating = $total_user_rating / $total_review;
        }

        // Prepare the output
        $output = [
            'average_rating'    => number_format($average_rating, 1), // function is useful for formatting numbers
            'total_review'      => $total_review,
            'five_star_review'  => $five_star_review,
            'four_star_review'  => $four_star_review,
            'three_star_review' => $three_star_review,
            'two_star_review'   => $two_star_review,
            'one_star_review'   => $one_star_review,
            'review_data'       => $review_content
        ];

        echo json_encode($output);
    }