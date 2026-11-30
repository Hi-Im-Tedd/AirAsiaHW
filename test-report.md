# TEST REPORT

| Test ID | Test | Test steps and input | Expected Result | Actual Result | Pass or Fail status |
|---|---|---|---|---|---|
| T01 | Validation test harness | inputed php airasia-hw2/tests/validation-tests.php into the terminal | Valid Gift Card data returns PASS and all other return FAIL | Expected result was obtained | PASS |
| T02 | View Gift Card List | Logging in or Pressing Gift Card List in nav bar | The full list of all 20 gift cards will be presented | Expected result was obtained | PASS |
| T03 | View Gift Card Details | Clicking on the name or image of a gift card in the list | Details specific to the selected gift card will be presented | Expected result was obtained | PASS |
| T04 | Add Gift Card | Clicking on the Add New Card button atop the gift card list or clicking on Add Gift Card on the nav bar | A new gift card will be added to the database and presented in the giftcard listing once inputs are valid | Expected result was obtained | PASS |
| T05 | Update Gift Card | Clicking the Update Gift Card button on the Gift Card Details page | The entered information, once valid will overwrite the current gift card information and be presented in the gift card list and gift card details | Expected result was obtained | PASS |
| T06 | Delete Gift Card | Clicking the Delete Gift Card button on the Gift Card Details page | A confirmation request will be presented before a card can be deleted. Once confirmed the card will be removed from the database and therefore removed from the listing | Expected result obtained | PASS |
| T07 | Invalid or altered input handling | Attempting to enter .3434335533432 for the card value of a Gift Card | Error message appears and input is not accepted | Expecte result was obtained | PASS |
| T08 | Invalid Gift Card identifier handling | Tried to enter a name longer than the require limit when updating a giftcard | Field will not access values above the maximum character limit | Expected result obtained | PASS |
| T09 | Admin Login | Logged in with username bsmith and password mysecret | Admin can log in with bsmith and mysecret | Expected result obtained | PASS |
| T10 | Customer Login | Logged in with username pjones and password acrobat | Customer can log in with pjones and acrobat | Expected result obtained | PASS |
| T11 | Invalid Login | Attempting to login with incorrect username/password | Login fails safely with an incorrect username and password | Expected result was obtained | PASS |
| T12 | Unauthenticated page access | Attempting to access the Add Customer page without logging in | A user who is not logged in is redirected to login.php | Expected result was obtained | PASS |
| T13 | Customer attempts Admin page access | Logged in as pjones and attempted to access the Add Customer page | The Customer is denied access to an Admin only page | Expected result was obtained | PASS |
| T14 | Add Customer | Used Admin account to create a new customer account | Admin creates a new customer and the sotred password is hashed | Expected result obtained | PASS | 
| T15 | Successful redemption | Used the admin account bsmith to redeem a giftcard | A redemption record is created and the Customer's points decreased by the required amount | Expected result obtained | PASS |
| T16 | Insufficient point redemption | Used newly created customer account with 0 points to do a redemption | No redemption record is created and the Customer's points do not change | Expected result was obtained | PASS |