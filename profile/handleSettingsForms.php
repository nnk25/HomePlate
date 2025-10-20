<?php

    if($_SERVER["REQUEST_METHOD"] == "POST") {
        if(!isset($_SESSION)) session_start();
        require_once '../includes/Users/Customer.php';
        require_once '../includes/Users/User.php';
        require_once '../includes/Database.php';
        require_once '../config.php';
        global $db;
        $dbConnection = $db;
        $customer = new Customer();
        $user = new User($dbConnection);
        $customerAddress = new CustomerAddress($dbConnection);
        $customerFavorites = new CustomerFavorites($dbConnection);

        $userId = $_SESSION['user_id'];
        $customerProfile = $customer->getById($userId)["data"][0];

        if(isset($_POST['update_profile'])) {
            $profileData = [
                'first_name' => $_POST['first_name'] ?? '',
                'last_name' => $_POST['last_name'] ?? '',
                'profile_image' => $_POST['profile_image'] ?? ''
            ];
            $userData = [
                'email' => $_POST['email'],
                'phone' => $_POST['phone']
            ];

            if($customerProfile) {
                try {            
                    $customer->updateCustomer($customerProfile['user_id'], $profileData);
                    $user->updateUser($userId, $userData);
                    $_SESSION["phone"] = $userData['phone'];
                    $_SESSION["email"] = $userData['email'];
                } catch (Exception $e) {
                    echo $e->getMessage();
                }   
            } else {
                $profileData['user_id'] = $userId;
                try {
                    $customer->createCustomer($profileData);
                } catch (Exception $e) {
                    echo $e->getMessage();
                }
            }
        }

        if(isset($_POST['add_address'])) {
            $addressData = [
                'address_line1' => $_POST['addr_line_1'],
                'address_line2' => $_POST['addr_line_2'],
                'city' => $_POST['city'],
                'state' => $_POST['state'],
                'postal_code' => $_POST['postal_code'],
                'country' => $_POST['country'],
                'is_default' => isset($_POST['is_default']) ? 1 : 0
            ];
            $customerAddress->addAddress($customerProfile['id'], $addressData);
        }

        if(isset($_POST['update_address'])) {
            $addressId = $_POST['address_id'];
            $addressData = [
                'address_line1' => $_POST['addr_line_1'],
                'address_line2' => $_POST['addr_line_2'],
                'city' => $_POST['city'],
                'state' => $_POST['state'],
                'postal_code' => $_POST['postal_code'],
                'country' => $_POST['country'],
                'is_default' => $_POST['is_default']
            ];
            $customerAddress->updateAddress($addressId, $addressData);
        }

        if(isset($_POST['delete_address'])) {
            $addressId = $_POST['address_id'];
            $customerAddress->deleteAddress($addressId);
        }

        if(isset($_POST['change_password'])) {
            if($_POST['new_password'] === $_POST['confirm_password']) {
                try {
                    $user->setPassword($userId, $_POST['new_password']);
                } catch (Exception $e) {
                    echo $e->getMessage();
                }
            } else {
                echo "Passwords do not match.";
            }
        }

        if(isset($_POST['delete_account'])) {
            try {
                $customer->deleteCustomer($userId);
                session_destroy();
                header("Location: ../index.php");
                exit;
            } catch (Exception $e) {
                echo $e->getMessage();
            }
        }


        header("Location: ../profile/settings.php");
        exit;
    } else {
        header("Location: ../profile/settings.php");
        exit;
    }