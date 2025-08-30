<?php

namespace App\Traits;
use DB;

trait FakeFactory
{
    /**
     * https://fakerphp.org/formatters/
     */
    
    /**
     * uniqueMe
     *
     * @param  String $tableName
     * @return String (Numeric)
     */
    public static function uniqueMe($tableName)
    {
        $count = DB::table($tableName)->count(); 
        return self::uniqueInit() + $count + 5;
    }
    
    /**
     * uniqueInit
     *
     * @return String (Numeric)
     */
    public static function uniqueInit() 
    {
        $microtime = microtime(true);
        $second = date('s');
        $microtimeExplode = explode('.', $microtime);
        return $second . end($microtimeExplode);
    }
    
    /**
     * uniqueEmail
     *
     * @param  String $email
     * @param  Number $uniqueId
     * @return String
     */
    public static function uniqueEmail($email = null, $uniqueId = null)
    {
        if (empty($email) || empty($uniqueId)) {
            return $email;
        }
        $emailExplode = explode('@', $email);
        return $emailExplode[0] . $uniqueId . '@' . end($emailExplode);
    }
    
    /**
     * uniqueUsername
     *
     * @param  String $username
     * @param  Number $uniqueId
     * @return String
     */
    public static function uniqueUsername($username = null, $uniqueId = null)
    {
        if (empty($username) || empty($uniqueId)) {
            return $username;
        }
        return $username . $uniqueId;
    }
    
    /**
     * uniquePhoneNumber
     *
     * @param  Number $uniqueId
     * @return String
     */
    public static function uniquePhoneNumber($uniqueId = null)
    {
        $start = fake()->randomElement(['91', '80', '73', '45', '85']); 
        if (empty($uniqueId)) {
            return str_pad($start, 10, rand(1, 9));
        }
        return str_pad(($start + $uniqueId), 10, (rand(1, 9) + rand(1, 9) + (rand(1, 9))));
    }
    
    /**
     * uniqueProfileId
     *
     * @param  Number $uniqueId
     * @return String
     */
    public static function uniqueProfileId($uniqueId = null)
    { 
        if (empty($uniqueId)) {
            return str_pad('1000', 16, 0, STR_PAD_LEFT);
        }
        return str_pad($uniqueId, 16, (rand(1, 9) . rand(1, 9)) + (rand(1, 9) . rand(1, 9)), STR_PAD_LEFT);
    }
    
    /**
     * uniqueAccountId
     *
     * @param  Number $uniqueId
     * @return String
     */
    public static function uniqueAccountId($uniqueId = null)
    {
        if (empty($uniqueId)) {
            return str_pad('1000', 16, 0, STR_PAD_LEFT);
        }
        return str_pad($uniqueId, 16, (rand(1, 9) . rand(1, 9)) + (rand(1, 9) . rand(1, 9)), STR_PAD_LEFT);
    }
    
    /**
     * uniqueTimeDigits
     *
     * @return 10 digits
     */
    public static function uniqueTimeDigits()
    {
        return time(microtime(true));
    }

    /**
     * uniqueDateDigitis
     *
     * @return 10 digits
     */
    public static function uniqueDateDigitis()
    {
        return date('smdY');
    }
    
    /**
     * removePhoneNumberFormat
     *
     * @param  String $phoneNumber
     * @return String
     */
    public static function removePhoneNumberFormat($phoneNumber = null) 
    {
        if (empty($phoneNumber)) {
            return null;
        }
        return str_replace([' ', '+', '.', '-', '(', ')'], '', $phoneNumber);
    }
    
    /**
     * salutation
     *
     * @param  String $gender
     * @return String
     */
    public static function salutation($gender = null) 
    {
        if (empty($gender)) {
            return fake()->title();
        }

        $salutation = fake()->suffix();
        $gender = strtolower($gender);

        switch ($gender) {
            case 'male':
                $salutation = fake()->titleMale();
                break;
            case 'female':
                $salutation = fake()->titleFemale();
                break;
            case 'other':
                $salutation = '';
                break;
            default:
                $salutation = fake()->suffix();
        }
        return $salutation;
    }
    
    /**
     * fullName
     *
     * @param  String $gender
     * @return String
     */
    public static function fullName($gender = null) 
    {
        $fullName = fake()->name();
        if (empty($gender)) {
            return $fullName;
        }

        $gender = strtolower($gender);
        switch ($gender) {
            case 'male':
                $fullName = fake()->firstNameMale() . ' ' . fake()->lastName();
                break;
            case 'female':
                $fullName = fake()->firstNameFemale() . ' ' . fake()->lastName();
                break;
            default:
                $fullName = $fullName;
        }
        return $fullName;
    }
        
    /**
     * fullAddress
     *
     * @return String
     */
    public static function fullAddress()
    {
        return 'House - ' . fake()->buildingNumber() . ', ' . fake()->streetAddress() . ', ' . fake()->address() . ', ' . fake()->city() . ', ' . fake()->state() . ', Pincode - ' . fake()->postcode() . ', ' . fake()->country();
    }

    /**
     * geoAddress
     *
     * @return String
     */
    public static function geoAddress()
    {
        $str1 = 'House - ' . fake()->buildingNumber() . ', ' . fake()->streetAddress() . ', ' . fake()->address() . ', ' . fake()->city() . ', ' . fake()->state() . ', Pincode - ' . fake()->postcode() . ', ' . fake()->country();
        $str2 = '<br/>Latitude: ' . fake()->latitude() . ', Longitude: ' . fake()->longitude();
        $str3 = '<br/>Country Code: ' . fake()->countryCode() . ', Language Code: ' . fake()->languageCode() . ', Currency Code: ' . fake()->currencyCode();
        return $str1 . $str2 . $str3;
    }
    
    /**
     * businessPhoneNumber
     *
     * @return String
     */
    public static function businessPhoneNumber()
    {
        $businessPhoneNumber = self::removePhoneNumberFormat(fake()->phoneNumber());
        $randomCase = rand(1, 5);
        switch ($randomCase) {
            case 1:
                $businessPhoneNumber = fake()->phoneNumber();
                break;
            case 2:
                $businessPhoneNumber = fake()->tollFreePhoneNumber();
                break;
            case 3:
                $businessPhoneNumber = fake()->e164PhoneNumber();
                break;
            case 4:
                $businessPhoneNumber = '+91' . rand(11111, 99999) . rand(11111, 99999);
                break;
            case 5:
                $businessPhoneNumber = rand(11, 99) . rand(11, 99) . rand(11, 99) . rand(11, 99) . rand(11, 99);
                break;
            default:
                $businessPhoneNumber = $businessPhoneNumber;
        }
        return $businessPhoneNumber;
    }
    
    /**
     * randomNumber
     *
     * @param  Number $digits
     * @return String
     */
    public static function randomNumber($digits = 4)
    {
        return fake()->randomNumber($digits, true);
    }
    
    /**
     * randomFloat
     *
     * @param  Number $decimal
     * @param  Number $min
     * @param  Number $max
     * @return String (Number)
     */
    public static function randomFloat($decimal = 2, $min = null, $max = null)
    {
        if (empty($min) || empty($max) || empty($decimal)) {
            return fake()->randomFloat();
        }
        return fake()->randomFloat($decimal, $min, $max);
    }
    
    /**
     * randomElement
     *
     * @param  Array $elements
     * @return String
     */
    public static function randomElement($elements = array())
    {
        if (!is_array($elements) && empty($elements)) {
            return '';
        }
        return fake()->randomElement($elements);
    }
}