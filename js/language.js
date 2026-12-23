(function () {
  'use strict';
  var translations = {
    '\u0627\u0644\u062a\u0648\u0635\u064a\u0644 \u062d\u0633\u0628 \u0627\u0644\u0645\u0646\u0637\u0642\u0629 \u0648\u0634\u0631\u0643\u0629 \u0627\u0644\u062a\u0648\u0635\u064a\u0644': 'Delivery is arranged by the courier company',
    '\u0627\u0644\u0631\u0626\u064a\u0633\u064a\u0629': 'Home', '\u0645\u0644\u0627\u0628\u0633 \u0628\u0646\u0627\u062a\u064a': 'Girls', '\u0645\u0644\u0627\u0628\u0633 \u0648\u0644\u0627\u062f\u064a': 'Boys',
    '\u0627\u0643\u0633\u0633\u0648\u0627\u0631\u0627\u062a': 'Accessories', '\u0623\u0643\u0648\u0627\u0628': 'Mugs', '\u062f\u0628\u0627\u062f\u064a\u0628': 'Teddy bears', '\u0634\u0627\u0644\u0627\u062a': 'Scarves',
    '\u0645\u0646 \u0646\u062d\u0646': 'About us', '\u062a\u0648\u0627\u0635\u0644 \u0645\u0639\u0646\u0627': 'Contact us', '\u0633\u0644\u0629 \u0627\u0644\u062a\u0633\u0648\u0642': 'Shopping cart', '\u0627\u0644\u0633\u0644\u0629 \u0641\u0627\u0631\u063a\u0629': 'Your cart is empty',
    '\u0639\u0631\u0636 \u0627\u0644\u0633\u0644\u0629': 'View cart', '\u0625\u062a\u0645\u0627\u0645 \u0627\u0644\u0634\u0631\u0627\u0621': 'Checkout', '\u0625\u062a\u0645\u0627\u0645 \u0627\u0644\u0637\u0644\u0628': 'Place order',
    '\u0646\u0638\u0631\u0629 \u0639\u0627\u0645\u0629 \u0639\u0644\u0649 \u0627\u0644\u0645\u0646\u062a\u062c\u0627\u062a': 'Featured products', '\u062c\u0645\u064a\u0639 \u0627\u0644\u0645\u0646\u062a\u062c\u0627\u062a': 'All products', '\u062a\u0635\u0641\u064a\u0629 \u062d\u0633\u0628 \u0627\u0644\u0641\u0626\u0627\u062a': 'Filter by category', '\u0628\u062d\u062b': 'Search',
    '\u062a\u0633\u0648\u0642 \u0627\u0644\u0622\u0646': 'Shop now', '\u0627\u0643\u062a\u0634\u0641 \u0627\u0644\u0645\u062c\u0645\u0648\u0639\u0629': 'Explore collection', '\u0645\u062c\u0645\u0648\u0639\u0629 \u0645\u0644\u0627\u0628\u0633 \u0623\u0648\u0644\u0627\u062f': 'Boys collection', '\u0645\u0644\u0627\u0628\u0633 \u0645\u0631\u064a\u062d\u0629 … \u062a\u0646\u0627\u0633\u0628 \u0643\u0644 \u062d\u0631\u0643\u0629': 'Comfortable clothes for every move',
    '\u0625\u0636\u0627\u0641\u0629 \u0625\u0644\u0649 \u0627\u0644\u0633\u0644\u0629': 'Add to cart', '\u0623\u0636\u0641 \u0625\u0644\u0649 \u0627\u0644\u0633\u0644\u0629': 'Add to cart', '\u0641\u062a\u062d \u0635\u0641\u062d\u0629 \u0627\u0644\u0633\u0644\u0629': 'Open shopping cart',
    '\u0627\u0644\u0645\u0646\u062a\u062c': 'Product', '\u0627\u0644\u0633\u0639\u0631': 'Price', '\u0627\u0644\u0643\u0645\u064a\u0629': 'Quantity', '\u0627\u0644\u0645\u062c\u0645\u0648\u0639': 'Total', '\u0627\u0644\u0625\u062c\u0645\u0627\u0644:': 'Total:', '\u0625\u062c\u0645\u0627\u0644\u064a \u0627\u0644\u0633\u0644\u0629': 'Cart total', '\u0627\u0644\u0645\u062c\u0645\u0648\u0639 \u0627\u0644\u0641\u0631\u0639\u064a:': 'Subtotal:', '\u0627\u0644\u0634\u062d\u0646:': 'Delivery:', '\u062d\u0633\u0628 \u0634\u0631\u0643\u0629 \u0627\u0644\u062a\u0648\u0635\u064a\u0644': 'Courier company rate', '\u0627\u0644\u062e\u0635\u0645:': 'Discount:',
    '\u0628\u064a\u0627\u0646\u0627\u062a \u0627\u0644\u0639\u0645\u064a\u0644': 'Customer details', '\u0627\u0644\u0627\u0633\u0645 \u0627\u0644\u0643\u0627\u0645\u0644:': 'Full name:', '\u0631\u0642\u0645 \u0627\u0644\u062c\u0648\u0627\u0644:': 'Phone number:', '\u0627\u0644\u0645\u062f\u064a\u0646\u0629:': 'City:', '\u0627\u0644\u0639\u0646\u0648\u0627\u0646 \u0627\u0644\u062a\u0641\u0635\u064a\u0644\u064a:': 'Full address:', '\u0627\u062e\u062a\u0631 \u0627\u0644\u0645\u062f\u064a\u0646\u0629': 'Choose a city',
    '\u0645\u0646\u0627\u0637\u0642 \u0627\u0644\u062a\u0648\u0635\u064a\u0644': 'Delivery areas', '\u0627\u0644\u0645\u0646\u0627\u0637\u0642 \u0627\u0644\u062a\u0648\u0635\u064a\u0644': 'Delivery areas', '\u0637\u0631\u064a\u0642\u0629 \u0627\u0644\u062f\u0641\u0639': 'Payment method', '\u0627\u0644\u062f\u0641\u0639 \u0639\u0646\u062f \u0627\u0644\u0627\u0633\u062a\u0644\u0627\u0645': 'Cash on delivery', '\u064a\u0645\u0643\u0646\u0643 \u0627\u0644\u062f\u0641\u0639 \u0646\u0642\u062f\u0627\u064b \u0639\u0646\u062f \u0627\u0633\u062a\u0644\u0627\u0645 \u0637\u0644\u0628\u0643': 'You can pay cash when your order arrives', '\u0627\u0644\u062d\u062c\u0645': 'Size', '\u0627\u062e\u062a\u0631 \u0627\u0644\u062d\u062c\u0645': 'Choose size',
    '\u0627\u0644\u0627\u0633\u0645': 'Name', '\u0627\u0644\u0628\u0631\u064a\u062f \u0627\u0644\u0625\u0644\u0643\u062a\u0631\u0648\u0646\u064a': 'Email', '\u0631\u0633\u0627\u0644\u062a\u0643': 'Your message', '\u0625\u0631\u0633\u0627\u0644 \u0627\u0644\u0631\u0633\u0627\u0644\u0629': 'Send message', '\u0625\u0631\u0633\u0627\u0644 \u0639\u0628\u0631 \u0648\u0627\u062a\u0633\u0627\u0628': 'Send via WhatsApp', '\u0645\u0648\u0642\u0639\u0646\u0627': 'Our location', '\u0642\u0644\u0642\u064a\u0644\u064a\u0629': 'Qalqilya', '\u0627\u0644\u0645\u062c\u0645\u0648\u0639\u0627\u062a': 'Collections', '\u0639\u0646 Banda Kids': 'About Banda Kids',
    '\u062a\u0637\u0628\u064a\u0642': 'Apply', '\u062a\u062d\u062f\u064a\u062b \u0627\u0644\u0633\u0644\u0629': 'Update cart', '\u062a\u0645 \u062a\u0637\u0628\u064a\u0642 \u0627\u0644\u0643\u0648\u062f': 'Coupon applied', '\u062a\u0645\u062a \u0625\u0636\u0627\u0641\u0629 \u0627\u0644\u0645\u0646\u062a\u062c \u0625\u0644\u0649 \u0627\u0644\u0633\u0644\u0629 \u0628\u0646\u062c\u0627\u062d': 'Product added to cart successfully', '\u0627\u0644\u0631\u062c\u0627\u0621 \u0627\u062e\u062a\u064a\u0627\u0631 \u0627\u0644\u062d\u062c\u0645': 'Please choose a size', '\u0627\u0644\u0631\u062c\u0627\u0621 \u0625\u062f\u062e\u0627\u0644 \u0643\u0648\u062f \u0627\u0644\u062e\u0635\u0645': 'Please enter a coupon code', '\u062a\u0645 \u062a\u062d\u062f\u064a\u062b \u0627\u0644\u0633\u0644\u0629 \u0628\u0646\u062c\u0627\u062d': 'Cart updated successfully',
    '\u0627\u0644\u0631\u062c\u0627\u0621 \u0627\u062e\u062a\u064a\u0627\u0631 \u0627\u0644\u0645\u062f\u064a\u0646\u0629': 'Please choose a city', '\u0627\u0644\u0636\u0641\u0629 \u0627\u0644\u063a\u0631\u0628\u064a\u0629': 'West Bank', '\u0627\u0644\u0642\u062f\u0633': 'Jerusalem', '\u0645\u0646\u0627\u0637\u0642 \u0627\u0644\u062f\u0627\u062e\u0644 \u0627\u0644\u0645\u062d\u062a\u0644 (48)': 'Inside the occupied territories (48)',
    '\u0631\u0633\u0648\u0645 \u0627\u0644\u062a\u0648\u0635\u064a\u0644 \u062a\u064f\u062d\u062f\u062f \u0644\u0627\u062d\u0642\u064b\u0627 \u0645\u0646 \u0634\u0631\u0643\u0629 \u0627\u0644\u062a\u0648\u0635\u064a\u0644 \u062d\u0633\u0628 \u0627\u0644\u0645\u0646\u0637\u0642\u0629 \u0648\u0627\u0644\u0623\u0633\u0639\u0627\u0631 \u0627\u0644\u0645\u0639\u062a\u0645\u062f\u0629 \u0644\u062f\u064a\u0647\u0645.': 'Delivery fees are determined later by the courier company according to the area and their current rates.',
    '\u0627\u0643\u0633\u0633\u0648\u0627\u0631\u0627\u062a \u0623\u0637\u0641\u0627\u0644': 'Kids accessories',
    '\u0645\u062a\u062c\u0631 \u0645\u062a\u062e\u0635\u0635 \u0628\u0645\u0644\u0627\u0628\u0633 \u0648\u0645\u0633\u062a\u0644\u0632\u0645\u0627\u062a \u0627\u0644\u0623\u0637\u0641\u0627\u0644 \u0628\u0623\u0639\u0644\u0649 \u062c\u0648\u062f\u0629 \u0648\u0623\u0641\u0636\u0644 \u0627\u0644\u0623\u0633\u0639\u0627\u0631. \u0646\u0633\u0639\u062f \u0628\u062e\u062f\u0645\u062a\u0643\u0645 \u062f\u0627\u0626\u0645\u0627\u064b ❤️': 'A curated children\'s store with quality essentials, thoughtful details, and friendly service.',
    '\u0644\u0623\u064a \u0627\u0633\u062a\u0641\u0633\u0627\u0631 \u062a\u0648\u0627\u0635\u0644 \u0645\u0639\u0646\u0627 \u0639\u0628\u0631 \u0635\u0641\u062d\u0627\u062a\u0646\u0627 \u0623\u0648 \u0648\u0627\u062a\u0633\u0627\u0628.': 'For any question, reach us through our social pages or WhatsApp.',
    '\u0646\u062e\u062a\u0627\u0631 \u0644\u0637\u0641\u0644\u0643\n\u0623\u062c\u0645\u0644 \u0627\u0644\u062a\u0641\u0627\u0635\u064a\u0644': 'We choose the sweetest details for your child',
    '\u0646\u062e\u062a\u0627\u0631 \u0644\u0637\u0641\u0644\u0643 \u0623\u062c\u0645\u0644 \u0627\u0644\u062a\u0641\u0627\u0635\u064a\u0644': 'We choose the sweetest details for your child',
    '\u0641\u064a Banda Kids \u0646\u0624\u0645\u0646 \u0623\u0646 \u0645\u0644\u0627\u0628\u0633 \u0627\u0644\u0623\u0637\u0641\u0627\u0627\u0644 \u064a\u062c\u0628 \u0623\u0646 \u062a\u0643\u0648\u0646 \u0645\u0631\u064a\u062d\u0629\u060c \u0639\u0645\u0644\u064a\u0629\u060c \u062c\u0645\u064a\u0644\u0629\u060c \u0648\u0645\u0646\u0627\u0633\u0628\u0629 \u0644\u0643\u0644 \u0644\u062d\u0638\u0629 \u0645\u0646 \u064a\u0648\u0645\u0647\u0645.': 'At Banda Kids, we believe children\'s clothes should be comfortable, practical, beautiful, and ready for every moment.',
    '\u0628\u062f\u0623\u0646\u0627 \u0645\u0646 \u062d\u0628\u0646\u0627 \u0644\u0639\u0627\u0644\u0645 \u0627\u0644\u0623\u0637\u0641\u0627\u0644 \u0648\u0631\u063a\u0628\u062a\u0646\u0627 \u0641\u064a \u062a\u0642\u062f\u064a\u0645 \u0642\u0637\u0639 \u062a\u062c\u0645\u0639 \u0628\u064a\u0646 \u0627\u0644\u0631\u0627\u062d\u0629 \u0648\u0627\u0644\u0623\u0646\u0627\u0642\u0629. \u0646\u062e\u062a\u0627\u0631 \u0645\u062c\u0645\u0648\u0639\u0627\u062a\u0646\u0627 \u0628\u0639\u0646\u0627\u064a\u0629 \u0644\u062a\u0646\u0627\u0633\u0628 \u0627\u0644\u0644\u0639\u0628\u060c \u0627\u0644\u062e\u0631\u0648\u062c\u060c \u0648\u0627\u0644\u0647\u062f\u0627\u064a\u0627\u060c \u0645\u0639 \u062a\u062c\u0631\u0628\u0629 \u062a\u0633\u0648\u0642 \u0628\u0633\u064a\u0637\u0629 \u0648\u0645\u0645\u062a\u0639\u0629 \u0644\u0644\u0623\u0647\u0644.': 'We started with a love for children\'s fashion and a desire to offer pieces that balance comfort and style. Our collections are carefully selected for play, outings, and gifts, with a simple and enjoyable shopping experience for parents.',
    '\u0645\u0646\u062a\u062c\u0627\u062a \u0645\u062e\u062a\u0627\u0631\u0629\u060c \u0635\u0648\u0631 \u0648\u0627\u0636\u062d\u0629\u060c \u0623\u0633\u0639\u0627\u0631 \u0645\u0646\u0627\u0633\u0628\u0629\u060c \u0648\u062e\u062f\u0645\u0629 \u0642\u0631\u064a\u0628\u0629 \u0645\u0646\u0643\u0645. \u0647\u062f\u0641\u0646\u0627 \u0623\u0646 \u062a\u0635\u0644 \u0627\u0644\u0642\u0637\u0639\u0629 \u0627\u0644\u062a\u064a \u0627\u062e\u062a\u0631\u062a\u0645\u0648\u0647\u0627 \u0643\u0645\u0627 \u062a\u062e\u064a\u0644\u062a\u0645\u0648\u0647\u0627\u060c \u0648\u0623\u0646 \u064a\u0639\u0648\u062f \u0623\u0637\u0641\u0627\u0644\u0643\u0645 \u0644\u0627\u0631\u062a\u062f\u0627\u0626\u0647\u0627 \u0628\u062d\u0628.': 'Selected products, clear photos, fair prices, and friendly service. We want every piece to arrive as you imagined it and become a favorite for your children.',
    '\u0646\u0631\u0643\u0632 \u0639\u0644\u0649 \u0627\u0644\u062e\u0627\u0645\u0627\u062a \u0648\u0627\u0644\u062a\u0635\u0627\u0645\u064a\u0645 \u0627\u0644\u062a\u064a \u062a\u0645\u0646\u062d \u0627\u0644\u0637\u0641\u0644 \u062d\u0631\u064a\u0629 \u0627\u0644\u062d\u0631\u0643\u0629.': 'We focus on fabrics and designs that give children freedom to move.',
    '\u062a\u0634\u0643\u064a\u0644\u0629 \u0645\u0646\u0627\u0633\u0628\u0629 \u0644\u0644\u0645\u0644\u0627\u0628\u0633\u060c \u0627\u0644\u0625\u0643\u0633\u0633\u0648\u0627\u0631\u0627\u062a\u060c \u0648\u0627\u0644\u0647\u062f\u0627\u064a\u0627 \u0627\u0644\u0635\u063a\u064a\u0631\u0629.': 'A lovely selection of clothing, accessories, and small gifts.',
    '\u0641\u0631\u064a\u0642\u0646\u0627 \u062c\u0627\u0647\u0632 \u0644\u0645\u0633\u0627\u0639\u062f\u062a\u0643\u0645 \u0642\u0628\u0644 \u0627\u0644\u0637\u0644\u0628 \u0648\u0628\u0639\u062f\u0647 \u0628\u0643\u0644 \u0645\u062d\u0628\u0629.': 'Our team is ready to help before and after your order with care.',
    '\u0644\u062f\u064a\u0643\u0645 \u0633\u0624\u0627\u0644 \u0639\u0646 \u0627\u0644\u0645\u0642\u0627\u0633 \u0623\u0648 \u0627\u0644\u0637\u0644\u0628\u061f \u0627\u062a\u0631\u0643\u0648\u0627 \u0644\u0646\u0627 \u0631\u0633\u0627\u0644\u0629 \u0648\u0633\u0646\u0643\u0648\u0646 \u0633\u0639\u062f\u0627\u0621 \u0628\u0645\u0633\u0627\u0639\u062f\u062a\u0643\u0645.': 'Have a question about sizing or an order? Leave us a message and we will be happy to help.',
    '\u0641\u0631\u064a\u0642 Banda Kids \u0645\u0648\u062c\u0648\u062f \u0644\u0644\u0625\u062c\u0627\u0628\u0629 \u0639\u0646 \u0627\u0633\u062a\u0641\u0633\u0627\u0631\u0627\u062a\u0643\u0645 \u0648\u0645\u0633\u0627\u0639\u062f\u062a\u0643\u0645 \u0641\u064a \u0627\u062e\u062a\u064a\u0627\u0631 \u0627\u0644\u0642\u0637\u0639\u0629 \u0627\u0644\u0645\u0646\u0627\u0633\u0628\u0629.': 'The Banda Kids team is here to answer your questions and help you choose the right piece.',
    '\u0642\u0635\u0629 Banda Kids': 'The Banda Kids story',
    '\u0641\u064a Banda Kids \u0646\u0624\u0645\u0646 \u0623\u0646 \u0645\u0644\u0627\u0628\u0633 \u0627\u0644\u0623\u0637\u0641\u0627\u0644 \u064a\u062c\u0628 \u0623\u0646 \u062a\u0643\u0648\u0646 \u0645\u0631\u064a\u062d\u0629\u060c \u0639\u0645\u0644\u064a\u0629\u060c \u062c\u0645\u064a\u0644\u0629\u060c \u0648\u0645\u0646\u0627\u0633\u0628\u0629 \u0644\u0643\u0644 \u0644\u062d\u0638\u0629 \u0645\u0646 \u064a\u0648\u0645\u0647\u0645.': 'At Banda Kids, we believe children\'s clothes should be comfortable, practical, beautiful, and ready for every moment.',
    '\u0645\u0627 \u0627\u0644\u0630\u064a \u064a\u0645\u064a\u0632\u0646\u0627\u061f': 'What makes us different?',
    '\u0631\u0627\u062d\u0629 \u0623\u0648\u0644\u0627\u064b': 'Comfort first',
    '\u0627\u062e\u062a\u064a\u0627\u0631\u0627\u062a \u0644\u0637\u064a\u0641\u0629': 'Lovely choices',
    '\u0646\u062d\u0646 \u0642\u0631\u064a\u0628\u0648\u0646': 'We are close to you',
    '\u0646\u062d\u0646 \u0646\u062d\u0628 \u0623\u0646 \u0646\u0633\u0645\u0639 \u0645\u0646\u0643\u0645': 'We would love to hear from you',
    '\u062a\u0648\u0627\u0635\u0644\u0648\u0627 \u0645\u0639\u0646\u0627\n\u0628\u0643\u0644 \u0633\u0647\u0648\u0644\u0629': 'Get in touch\neasily',
    '\u062a\u0648\u0627\u0635\u0644\u0648\u0627 \u0645\u0639\u0646\u0627 \u0628\u0643\u0644 \u0633\u0647\u0648\u0644\u0629': 'Get in touch easily',
    '\u064a\u0633\u0639\u062f\u0646\u0627 \u062a\u0648\u0627\u0635\u0644\u0643\u0645': 'We are happy to hear from you',
    '\u0646\u0633\u062a\u0642\u0628\u0644 \u0631\u0633\u0627\u0626\u0644\u0643\u0645 \u064a\u0648\u0645\u064a\u0627\u064b': 'We receive your messages daily',
    '\u0627\u0644\u0639\u0646\u0648\u0627\u0646 \u0627\u0644\u0643\u0627\u0645\u0644 \u0645\u0639 \u0631\u0642\u0645 \u0627\u0644\u0645\u0646\u0632\u0644 \u0648\u0627\u0644\u062d\u064a...': 'Enter your full address, house number and neighborhood...',
    '\u0627\u0643\u062a\u0628 \u0627\u0633\u0645\u0643': 'Enter your name',
    '\u0643\u064a\u0641 \u064a\u0645\u0643\u0646\u0646\u0627 \u0645\u0633\u0627\u0639\u062f\u062a\u0643\u061f': 'How can we help you?'
    , '\u0623\u0631\u0633\u0644 \u0631\u0633\u0627\u0644\u0629': 'Send a message',
    '\u0642\u0644\u0642\u064a\u0644\u064a\u0629\u060c \u0641\u0644\u0633\u0637\u064a\u0646': 'Qalqilya, Palestine',
    '\u0648\u0627\u062a\u0633\u0627\u0628: 059 999 9999': 'WhatsApp: 059 999 9999',
    '\u0627\u0628\u062d\u062b \u0639\u0646 \u0645\u0646\u062a\u062c...': 'Search for a product...'
  };
  var originalText = new WeakMap(), originalElementText = new WeakMap(), currentLanguage = 'ar';
  function normalize(value) { return String(value || '').replace(/\s+/g, ' ').trim(); }
  var phraseTranslations = {
    '\u0627\u0644\u0645\u062c\u0645\u0648\u0639:': 'Total:',
    '\u0627\u0644\u062d\u062c\u0645:': 'Size:',
    '\u0627\u0644\u0633\u0644\u0629 \u0641\u0627\u0631\u063a\u0629': 'Your cart is empty',
    '\u0645\u0646\u0627\u0637\u0642 \u0627\u0644\u062a\u0648\u0635\u064a\u0644': 'Delivery areas',
    '\u0627\u0644\u0645\u0646\u062a\u062c': 'Product',
    '\u0627\u0644\u0625\u062c\u0645\u0627\u0644': 'Total'
  };
  function translateString(value, language) {
    if (language !== 'en') return value;
    var source = normalize(value), direct = translations[source];
    if (direct) return direct;
    var result = value;
    Object.keys(phraseTranslations).forEach(function (phrase) {
      result = result.split(phrase).join(phraseTranslations[phrase]);
    });
    return result;
  }
  function translateTree(root, language) {
    var walker = document.createTreeWalker(root || document.body, NodeFilter.SHOW_TEXT), nodes = [];
    while (walker.nextNode()) nodes.push(walker.currentNode);
    nodes.forEach(function (node) {
      if (!node.parentElement || /^(SCRIPT|STYLE|NOSCRIPT)$/i.test(node.parentElement.tagName)) return;
      if (!originalText.has(node)) originalText.set(node, node.nodeValue);
      var source = originalText.get(node), lead = source.match(/^\s*/)[0], trail = source.match(/\s*$/)[0];
      var translated = lead + translateString(source, language) + trail;
      if (node.nodeValue !== translated) node.nodeValue = translated;
    });
    (root || document).querySelectorAll('input, textarea, [title], [aria-label]').forEach(function (element) {
      ['placeholder', 'title', 'aria-label'].forEach(function (attribute) {
        if (!element.hasAttribute(attribute)) return;
        var source = element.getAttribute('data-bk-' + attribute) || element.getAttribute(attribute);
        if (!element.hasAttribute('data-bk-' + attribute)) element.setAttribute('data-bk-' + attribute, source);
        var translatedAttribute = translateString(source, language);
        if (element.getAttribute(attribute) !== translatedAttribute) element.setAttribute(attribute, translatedAttribute);
      });
    });
    document.querySelectorAll('[data-en]').forEach(function (element) {
      if (!originalElementText.has(element)) originalElementText.set(element, element.textContent);
      var arabicSource = element.getAttribute('data-ar') || originalElementText.get(element) || element.getAttribute('data-bk-ar') || '';
      if (!element.hasAttribute('data-bk-ar')) element.setAttribute('data-bk-ar', arabicSource);
      var translatedElement = language === 'en' ? element.getAttribute('data-en') : arabicSource;
      if (element.textContent !== translatedElement) element.textContent = translatedElement;
    });
  }
  function setLanguage(language) {
    currentLanguage = language === 'en' ? 'en' : 'ar';
    document.documentElement.lang = currentLanguage;
    document.documentElement.dir = currentLanguage === 'en' ? 'ltr' : 'rtl';
    document.body.classList.toggle('bk-english', currentLanguage === 'en');
    if (window.bandaRefreshHeroSlider) window.setTimeout(window.bandaRefreshHeroSlider, 80);
    try { localStorage.setItem('bk_language', currentLanguage); } catch (e) {}
    translateTree(document.body, currentLanguage);
    document.querySelectorAll('.js-language').forEach(function (button) { button.classList.toggle('is-active-language', button.dataset.language === currentLanguage); });
  }
  window.bkT = function (arabic, english) { return currentLanguage === 'en' ? english : arabic; };
  window.setBandaLanguage = setLanguage;
  document.addEventListener('click', function (event) {
    var button = event.target.closest && event.target.closest('.js-language');
    if (!button) return;
    event.preventDefault();
    setLanguage(button.dataset.language);
  }, true);
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.js-language').forEach(function (button) { button.addEventListener('click', function (event) { event.preventDefault(); setLanguage(button.dataset.language); }); });
    var saved = 'ar'; try { saved = localStorage.getItem('bk_language') || 'ar'; } catch (e) {}
    setLanguage(saved);
    new MutationObserver(function () { translateTree(document.body, currentLanguage); }).observe(document.body, { childList: true, subtree: true });
  });
})();
