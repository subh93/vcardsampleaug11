<?php
/*
 * Localization Error Message
 * Mithilesh | mithilesh.org
 * Organisation : Brand Sync Asset
 * Created : 15 nov 2023
 */
return [

    //COMMON
      'inv-hdr' => 'Invalid Header',

    //Email
       'req-email' => 'Email is required !', //1001
       'req-email2l' => 'Email is too long !', //1002
       'req-email-inv' => ':email is invalid Email id', //1003
       'otp-max'=>'Maximum number of otp request attempt, you can request only 10 times in a day.', //1004
       'otp-sent' => 'Otp sent on requested email.', //1005
       'otp-rtry'=>'Please Try again !', //1006
    
    //Mobile
        'mob-req'=>'Mobile number is required !',
        'mob-inv'=>'Invalid mobile number !',
        'mob-bet'=>'Mobile number must be between 9 to 12 digit !',
        'mob-max'=>'Maximum number of otp request attempt, you can request only 5 times in a day.',
        'mob-try'=>'Please try again.',
        'mob-otp-sent'=>'Otp sent on requested mobile number.',
    
    //OTP msg - email & mobile both
        'otp-req'=>'OTP is required !',
        'otp-len'=>'Invalid OTP Length !',
        'otp-inv'=>'Invalid OTP',
        'otp-suc' =>'Successfully verified !',
        'emailmob-req'=>'Mobile number or Email, anyone is required !',
    
    //Singup msg
        'fname-req'=>'First name is required',
        'lname-req'=>'Last name is required',
        'username-req'=>'Username is required',
        'pass-req' =>'Password is required !',
        'fname-str' =>'First name accepted only a-z and A-Z',
        'lname-str' =>'Last name accepted only a-z and A-Z',
        'fname-len' =>'First Name maximum 25 char allowed',
        'lname-len' =>'First Name maximum 25 char allowed',
        'user-invalid'=>'Invalid username, allowed only alphanumeric(a-z & 0-9), dot(.) and hiphen (-), max 100 characters',
        'user-max'=>'Username max limit is less then or 50',
        'user-exhist'=>'Username is already registered.',
        'email-exhist'=>'Email is already registered.',
        'mobile-exhist'=>'Mobile is already registered.',
        'pass-max'=>'Password should be a minimum of 8 -16 characters and must include at least one upper case letter, one lower case letter and one numeric digit.',
        'signsucc'=>'User signed up successfully',
        'signtry'=>'Please try agian !',
        'both-e-m-notv'=>'Mobile and Email are not verified. Please try again.',
        'ref-issue'=>'Invalid refferal',
    
    //Login
        'emp-user'=>'Username required !!',
        'loginsucc'=>'User Logged in Successfully',
        'unauth'=>'Invalid Email ID or Password',
        
    //Forgot Mobile
        'mob-req-non'=>'Mobile not registered !',
        'email-req-non'=>'Email not registered or blocked or not verified, please try again!',
        'resetpasstoken'=>'Please find reset password token, expire in an hour.',
        'resetloginfail'=>'Please try again.',
        'invalid-user'=>'Invalid User, try agian.',
        'token-exp'=>'Your reset password token get expired. please try again.',
        'pass-updated'=>'Password is successfully updated !',
        'pass-mismatch'=>'Password is not matching with confirm password.',
        'mob-req-non-or' => 'Phone Number is not registered or blocked or not verified. Please try again',
        'email-req-non-or' => 'Email is not registered or not verify. Please try again',
    //Profile
        'showprofile'=>'Profile fetched successfully.',
        'mobile-assoc'=>'Mobile number is already associated with an account !',
        'email-assoc'=>'Email is already associated with an account !',
        'email-updated'=>'Email updated successfully.',
        'mobile-updated'=>'Phone Number updated successfully.',
        'profile-success'=> 'Profile updated successfully',
        'profile-fail'=>'Please try again.',
        'mismatch-pass'=>'New password and confirm password mismatch, try again',
        'mismatch-len'=>'Password length should be min 8 digit and max 25 character.',
        'pass-success'=>'Password successfully updated !',
        'pass-fail'=>'Old password is not matching in our record. Please try again.',
    
    //Search
        'search-req' => 'Please enter name or username for search user',
        'mismatch-slen' => 'Search text length should be min 3 or max 25 character',
        'frozen'=> 'Your account has been frozen. Please contact to support.',
        'user-reqr' => 'Either Email, Username or Mobile is required to login',
        'closed-success'=>'Account is successfully closed',
        'either-e-or-m-invalid' => 'Either email or mobile number is not verified.',
    
    //
        'user-nexhist' => 'Username is not exhist in our record, please try another.',
        'alredy-block'=>'User already blocked !',
        'blocked'=>'User successfully blocked.',
        'unblocked'=>'User unblocked successfully.',
        'file-max'=>'Picture should not exceed 10mb size.',
        'norecord'=>'No record found.',
        'noparameter'=>'Emails and Mobiles are blank. please try again.',
        'inv-dob'=>'Invalid Date of birth',
        'addr-to-big'=>'Address is too big, max 250 charrector length',
        'city-to-big'=>'City is too big, max 50 charrector length',
        'ssn-to-big'=>'SSN is too big, max 50 charrector length',
        'rcode-to-big'=>'Referral Code is too big, max 50 charrector length',
    
    //Account verification request
        'accreqsucc'=>'Your account has been successfully logged, We will revert you in max 3 days.',
        'accname-non' => 'Enter name on account ',
        'accifsc-non' => 'Enter IFSC code',
        'accnum-non' =>'Enter account number',
        'acctype-non' =>'Enter account type',
        'bankname-non' => "Enter bank name",
        'bankbranch-non' => 'Enter Bank Branch',
        'payadded'=>'Bank details Added successfully',
        'payfail' => 'Fail adding bank please try again.',
        'cardnum-non' => 'Enter card number',
        'nameoncard-non'=>'Enter name on card',
        'cardcvv-non'=>'Enter cvv',
        'cardbank-non'=>'Enter bank name',
        'payaddedcard'=>'Card details Added successfully',
        'upinumber-non'=>'Enter Upi number',
        'upiname-non'=>'Enter Upi name',
        'user-already'=>'User already a friend',
        'friend-added'=>'Friend requests have been sent.',
        'user-already-non' =>'User already a friend or do not exhist.',
        'user-not-frnd'=>'This user is not a friend of you. please unfriend who have your friend in list',
        'unfriend'=>'User un-friend from friend list successfully',
        'reported'=>'Reported Successfully !',
        'alredy-reported'=>'You have already reported this user',
        'reason-req'=>'Reason is requried.',
    
    // Reminder
        'reminder-added'=>'Reminder added successfully',
        'user-none'=>'User not available.',
        'reminder-updated' => 'Reminder updated successfully',
    
    //
        'payment-added' => 'Payment added successfully',
        'request-added' => 'Request added successfully',
        'acc-block-freez' => 'Your account is blocked, freeze or closed, Please contact administrator.'
];