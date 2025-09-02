<?php
require_once 'Database.php';
require_once 'Auth.php';

class User {
    private $db = null;
    private $auth = null;
    public function __construct() {
        $this->db = new Database();
        $this->auth = new Auth();
    }

    public function getCurrentUserInfo($userId = null) {
        $result = $this->auth->isLoggedIn();
        if(!$result) return false;
        $email = $result["username"];
        $role = $result["role"];
        if($userId) $id=$userId;
        else $id = $result["user_id"];
        $result = $this->db->runQuery("SELECT phone FROM users WHERE id=:id", ["id"=>$id]);
        $phone = $result["data"][0]["phone"];

        $firstName = "";
        $lastName = "";
        $profileImg = "";
        $dob = "";
        $addr1 = "";
        $addr2 = "";
        $city = "";
        $state = "";
        $postCode = "";
        $country = "";

        $businessName = "";
        $bio = "";
        $kitchenAddr = "";
        $rating = "";
        $totalOrders = "";

        switch($role) {
            case 'customer':
                $result = $this->db->runQuery("SELECT address_line1, address_line2, city, state, postal_code, country FROM customer_addresses WHERE customer_id=:id AND is_default=1", ["id"=>$id]);
                if($result["rowCount"] > 0) {
                    $result = $result["data"][0];
                    $addr1 = $result["address_line1"];
                    $addr2 = $result["address_line2"];
                    $city = $result["city"];
                    $state = $result["state"];
                    $postCode = $result["postal_code"];
                    $country = $result["country"];
                }

                $result = $this->db->runQuery("SELECT first_name, last_name, profile_image, date_of_birth FROM customer_profiles WHERE user_id=:id", ["id"=>$id]);
                if($result["rowCount"] < 1) break;
                $result = $result["data"][0];
                $firstName = $result["first_name"];
                $lastName = $result["last_name"];
                $profileImg = $result["profile_image"];
                $dob = $result["date_of_birth"];
                
                break;
                
                case 'cook':
                    $result = $this->db->runQuery("SELECT buisiness_name,first_name, last_name, profile_image, bio, kitchen_address, rating_average, total_orders FROM cook_profiles WHERE user_id=:id", ["id"=>$id]);
                    $result = $result["data"];
                    $businessName = $result["business_name"];
                    $firstName = $result["first_name"];
                    $lastName = $result["last_name"];
                    $profileImg = $result["profile_image"];
                    $bio = $result["bio"];
                    $kitchenAddr = $result["kitchen_address"];
                    $rating = $result["rating_average"];
                    $totalOrders = $result["total_orders"];

                    break;

        }


        return [
            "email"        => $email,
            "role"         => $role,
            "id"           => $id,
            "phone"        => $phone,
            "firstName"    => $firstName,
            "lastName"     => $lastName,
            "profileImg"   => $profileImg,
            "dob"          => $dob,
            "addr1"        => $addr1,
            "addr2"        => $addr2,
            "city"         => $city,
            "state"        => $state,
            "postCode"     => $postCode,
            "country"      => $country,
            "businessName" => $businessName,
            "bio"          => $bio,
            "kitchenAddr"  => $kitchenAddr,
            "rating"       => $rating,
            "totalOrders"  => $totalOrders
        ];
        
    }

    public function editUser($id, $data=[]) {
        if(!$id) return false;
        if(!isset($data)) return false;
        $email = $data["email"];
        $phone = $data["phone"];
        $fname = $data["fname"];
        $lname = $data["lname"];
        
        $result = $this->db->runQuery("UPDATE users SET email=:email, phone=:phone WHERE id=:id", ["email"=>$email, "phone"=>$phone, "id"=>$id]);
        
        $profileExists = $this->db->runQuery("SELECT id FROM customer_profiles WHERE user_id=:id", ["id"=>$id]);
        print_r($data);
        if($profileExists["rowCount"]) {
            $result = $this->db->runQuery("UPDATE customer_profiles SET first_name=:fname, last_name=:lname WHERE user_id=:id", ["fname"=>$fname, "lname"=>$lname, "id"=>$id]);
            echo "here";
            print_r($result);
        } else {
            $result = $this->db->runQuery("INSERT INTO customer_profiles (user_id, first_name,last_name) VALUES (:id, :fname, :lname)", ["id"=>$id, "fname"=>$fname, "lname"=>$lname]);
            print_r($result);
        }

        $_SESSION["username"] = $email;
    }
}

?>