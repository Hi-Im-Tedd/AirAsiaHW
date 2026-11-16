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

