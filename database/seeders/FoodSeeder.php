<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Food;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Full list (100+ items) – WITHOUT image or longDescription
        $items = [
            // 0 - 20 (original block)
            ['name' => 'Fish Fillet', 'price' => 750, 'description' => 'A rare cat skillet diced and marinated for your taste', 'category' => 'Food'],
            ['name' => 'Loaded Fries', 'price' => 300, 'description' => 'Fries cooked in cheese and added with brazilian pork', 'category' => 'Food'],
            ['name' => 'Ramen', 'price' => 700, 'description' => 'Hand baked noodles with marineri sauce accompanied with the traditional scones and eggs', 'category' => 'Food'],
            ['name' => 'Bhajia', 'price' => 500, 'description' => 'Bhajia accompanied by beef patties', 'category' => 'Snack'],
            ['name' => 'Mashed potatoes and beef', 'price' => 500, 'description' => 'Mashed potatoes accompanied with Beef slices and seaweed', 'category' => 'Food'],
            ['name' => 'Honey glazed beef', 'price' => 400, 'description' => 'The finest Bulgarian steak dipped and cooked entirely in Honey', 'category' => 'Food'],
            ['name' => 'Skewers', 'price' => 100, 'description' => 'A skewer endowed with beef pork and chicken then dipped in barbacue sauce', 'category' => 'Snack'],
            ['name' => 'Kentucky Fried Chicken', 'price' => 450, 'description' => '7 pieces of fried chicken', 'category' => 'Food'],
            ['name' => 'Vegetable salad', 'price' => 250, 'description' => 'A vegetarians delight consistiong of tomatoes, cauliflower, lettuce and black pepper', 'category' => 'Salad'],
            ['name' => 'Fruit salad', 'price' => 200, 'description' => 'An assortment of grapes, mangoes, strawberries and kiwi', 'category' => 'Salad'],
            ['name' => 'Meat lovers salad', 'price' => 350, 'description' => 'A salad mixed with beef chunks and brocolli', 'category' => 'Salad'],
            ['name' => 'Water', 'price' => 100, 'description' => 'A glass of Cold refreshing water', 'category' => 'Drinks'],
            ['name' => 'Tropical milkshake', 'price' => 300, 'description' => 'A cocktail of ice cream served with a piece of pineapple', 'category' => 'Drinks'],
            ['name' => 'Margharita', 'price' => 750, 'description' => 'Margharita served with lemon', 'category' => 'Cocktails'],
            ['name' => 'Baileys Irish', 'price' => 1200, 'description' => 'A litre of the finest Irish whiskey', 'category' => 'Alcohol'],
            ['name' => 'Champagne', 'price' => 750, 'description' => 'Dazzle in the delight of our best Champagne', 'category' => 'Alcohol'],
            ['name' => 'Tea', 'price' => 200, 'description' => 'A glass of Green Tea', 'category' => 'Hot Drinks'],
            ['name' => 'Mohito', 'price' => 800, 'description' => 'Lemon Mohito', 'category' => 'Cocktails'],
            ['name' => 'Long Island Ice Tea', 'price' => 1000, 'description' => '10% whisky and cranberry juice', 'category' => 'Cocktails'],
            ['name' => 'Pinacolada', 'price' => 600, 'description' => 'Pineapple juice', 'category' => 'Cocktails'],
            ['name' => 'Captain Morgan', 'price' => 1200, 'description' => 'A litre of the finest Rum', 'category' => 'Alcohol'],

            // 21 - 110 (additional 90 items)
            ['name' => 'Nyama Choma (Beef)', 'price' => 900, 'description' => 'Char-grilled Kenyan beef with kachumbari.', 'category' => 'Food'],
            ['name' => 'Ugali & Sukuma Wiki', 'price' => 350, 'description' => 'Classic cornmeal with sautéed greens.', 'category' => 'Food'],
            ['name' => 'Pilau Beef', 'price' => 600, 'description' => 'Spiced rice with tender beef.', 'category' => 'Food'],
            ['name' => 'Chapati (2pcs) & Beans', 'price' => 300, 'description' => 'Soft layered chapatis with stewed beans.', 'category' => 'Food'],
            ['name' => 'Chicken Biryani', 'price' => 800, 'description' => 'Fragrant rice with spiced chicken.', 'category' => 'Food'],
            ['name' => 'Mbuzi Choma (Goat)', 'price' => 1200, 'description' => 'Grilled goat served sizzling.', 'category' => 'Food'],
            ['name' => 'Tilapia Fry', 'price' => 850, 'description' => 'Crispy whole tilapia fry.', 'category' => 'Food'],
            ['name' => 'Masala Chips', 'price' => 450, 'description' => 'Fries tossed in spicy masala.', 'category' => 'Snack'],
            ['name' => 'Samosa (Beef) 3pcs', 'price' => 300, 'description' => 'Crispy beef samosas.', 'category' => 'Snack'],
            ['name' => 'Mandazi (4pcs)', 'price' => 200, 'description' => 'Lightly sweet East African donuts.', 'category' => 'Snack'],
            ['name' => 'Githeri Special', 'price' => 450, 'description' => 'Maize and beans stew.', 'category' => 'Food'],
            ['name' => 'Beef Stew & Rice', 'price' => 650, 'description' => 'Homestyle beef stew over rice.', 'category' => 'Food'],
            ['name' => 'Matumbo Fry', 'price' => 550, 'description' => 'Pan-fried tripe with spices.', 'category' => 'Food'],
            ['name' => 'Kienyeji Chicken', 'price' => 1100, 'description' => 'Free-range chicken stew.', 'category' => 'Food'],
            ['name' => 'Beef Burger', 'price' => 650, 'description' => 'Juicy patty with cheese.', 'category' => 'Snack'],
            ['name' => 'Chicken Wings (8pcs)', 'price' => 700, 'description' => 'Glazed spicy wings.', 'category' => 'Snack'],
            ['name' => 'Caesar Salad', 'price' => 500, 'description' => 'Crisp lettuce, dressing, croutons.', 'category' => 'Salad'],
            ['name' => 'Greek Salad', 'price' => 520, 'description' => 'Tomatoes, cucumbers, feta.', 'category' => 'Salad'],
            ['name' => 'Avocado & Mango Salad', 'price' => 550, 'description' => 'Tropical, creamy salad.', 'category' => 'Salad'],
            ['name' => 'Fresh Passion Juice', 'price' => 250, 'description' => 'Cold pressed passion fruit.', 'category' => 'Drinks'],
            ['name' => 'Mango Smoothie', 'price' => 350, 'description' => 'Creamy mango blend.', 'category' => 'Drinks'],
            ['name' => 'Dawa (Hot Honey-Lemon-Ginger)', 'price' => 250, 'description' => 'Kenyan classic immunity booster.', 'category' => 'Drinks'],
            ['name' => 'Iced Latte', 'price' => 300, 'description' => 'Chilled espresso & milk.', 'category' => 'Drinks'],
            ['name' => 'Masala Tea (Chai)', 'price' => 200, 'description' => 'Spiced Kenyan tea.', 'category' => 'Hot Drinks'],
            ['name' => 'Tusker Lager (500ml)', 'price' => 300, 'description' => 'Classic Kenyan lager.', 'category' => 'Alcohol'],
            ['name' => 'Guinness Stout (500ml)', 'price' => 350, 'description' => 'Bold dark stout.', 'category' => 'Alcohol'],
            ['name' => 'White Cap Lager (500ml)', 'price' => 300, 'description' => 'Smooth, crisp lager.', 'category' => 'Alcohol'],
            ['name' => 'Red Wine (Glass)', 'price' => 600, 'description' => 'House red wine.', 'category' => 'Alcohol'],
            ['name' => 'White Wine (Glass)', 'price' => 600, 'description' => 'House white wine.', 'category' => 'Alcohol'],
            ['name' => 'Mojito Classic', 'price' => 700, 'description' => 'Mint, lime, soda cocktail.', 'category' => 'Cocktails'],
            ['name' => 'Tequila Sunrise', 'price' => 750, 'description' => 'Citrus & grenadine layers.', 'category' => 'Cocktails'],
            ['name' => 'Pina Colada', 'price' => 800, 'description' => 'Pineapple & coconut cream.', 'category' => 'Cocktails'],
            ['name' => 'Bloody Mary', 'price' => 800, 'description' => 'Tomato, spice, and spirit.', 'category' => 'Cocktails'],
            ['name' => 'Blue Lagoon', 'price' => 780, 'description' => 'Citrus, soda, blue hue.', 'category' => 'Cocktails'],
            ['name' => 'Beef Wet Fry & Ugali', 'price' => 700, 'description' => 'Spicy wet-fry beef.', 'category' => 'Food'],
            ['name' => 'Veggie Stir-Fry & Rice', 'price' => 520, 'description' => 'Colorful veggie medley.', 'category' => 'Food'],
            ['name' => 'Chicken Tikka Skewers', 'price' => 750, 'description' => 'Marinated chicken sticks.', 'category' => 'Snack'],
            ['name' => 'Onion Rings (Large)', 'price' => 350, 'description' => 'Crispy onion rings.', 'category' => 'Snack'],
            ['name' => 'Fish Fingers (8pcs)', 'price' => 600, 'description' => 'Golden fish strips.', 'category' => 'Snack'],
            ['name' => 'Kachumbari Bowl', 'price' => 250, 'description' => 'Tomato-onion salad.', 'category' => 'Salad'],
            ['name' => 'Cobb Salad', 'price' => 650, 'description' => 'Chicken, egg, avocado salad.', 'category' => 'Salad'],
            ['name' => 'House Lemonade', 'price' => 220, 'description' => 'Fresh lemon cooler.', 'category' => 'Drinks'],
            ['name' => 'Ginger Soda', 'price' => 220, 'description' => 'Sparkling ginger drink.', 'category' => 'Drinks'],
            ['name' => 'Hot Chocolate', 'price' => 280, 'description' => 'Creamy cocoa cup.', 'category' => 'Hot Drinks'],
            ['name' => 'Irish Coffee', 'price' => 700, 'description' => 'Coffee with a spirited twist.', 'category' => 'Cocktails'],
            ['name' => 'Whiskey (Single)', 'price' => 500, 'description' => 'Neat or on the rocks.', 'category' => 'Alcohol'],
            ['name' => 'Vodka (Single)', 'price' => 450, 'description' => 'Clean, crisp spirit.', 'category' => 'Alcohol'],
            ['name' => 'Gin & Tonic', 'price' => 650, 'description' => 'Classic G&T.', 'category' => 'Cocktails'],
            ['name' => 'Beef Sausage (2pcs)', 'price' => 220, 'description' => 'Grilled beef sausages.', 'category' => 'Snack'],
            ['name' => 'Egg & Chips', 'price' => 350, 'description' => 'Sunny-side eggs with fries.', 'category' => 'Snack'],
            ['name' => 'Paneer Tikka Wrap', 'price' => 520, 'description' => 'Spiced paneer wrap.', 'category' => 'Snack'],
            ['name' => 'Vegetable Spring Rolls (6pcs)', 'price' => 300, 'description' => 'Crispy veggie rolls.', 'category' => 'Snack'],
            ['name' => 'BBQ Pork Ribs (Half Rack)', 'price' => 1200, 'description' => 'Sticky, smoky ribs.', 'category' => 'Food'],
            ['name' => 'Beef Lasagna', 'price' => 850, 'description' => 'Layers of pasta & beef.', 'category' => 'Food'],
            ['name' => 'Mushroom Soup', 'price' => 380, 'description' => 'Creamy mushroom bowl.', 'category' => 'Food'],
            ['name' => 'Garlic Bread (6pcs)', 'price' => 300, 'description' => 'Buttery garlic toasts.', 'category' => 'Snack'],
            ['name' => 'Grilled Vegetable Sandwich', 'price' => 500, 'description' => 'Toasted veggie stack.', 'category' => 'Snack'],
            ['name' => 'Club Sandwich', 'price' => 650, 'description' => 'Triple-decker classic.', 'category' => 'Snack'],
            ['name' => 'Beef Shawarma', 'price' => 650, 'description' => 'Spiced beef wrap.', 'category' => 'Snack'],
            ['name' => 'Chicken Shawarma', 'price' => 620, 'description' => 'Marinated chicken wrap.', 'category' => 'Snack'],
            ['name' => 'Orange Juice (Fresh)', 'price' => 280, 'description' => 'Freshly squeezed OJ.', 'category' => 'Drinks'],
            ['name' => 'Strawberry Milkshake', 'price' => 380, 'description' => 'Creamy strawberry shake.', 'category' => 'Drinks'],
            ['name' => 'Espresso (Double)', 'price' => 220, 'description' => 'Strong coffee shot.', 'category' => 'Hot Drinks'],
            ['name' => 'Cappuccino', 'price' => 300, 'description' => 'Espresso with foam.', 'category' => 'Hot Drinks'],
            ['name' => 'Americano', 'price' => 250, 'description' => 'Espresso with hot water.', 'category' => 'Hot Drinks'],
            ['name' => 'Negroni', 'price' => 900, 'description' => 'Bittersweet classic.', 'category' => 'Cocktails'],
            ['name' => 'Old Fashioned', 'price' => 900, 'description' => 'Spirit, bitters, sugar.', 'category' => 'Cocktails'],
            ['name' => 'Margarita', 'price' => 850, 'description' => 'Zesty lime cocktail.', 'category' => 'Cocktails'],
            ['name' => 'Tequila Shot', 'price' => 450, 'description' => 'Served with lime & salt.', 'category' => 'Alcohol'],
            ['name' => 'Rum & Coke', 'price' => 550, 'description' => 'Simple highball.', 'category' => 'Cocktails'],
            ['name' => 'Vanilla Ice Cream (2 scoops)', 'price' => 250, 'description' => 'Classic vanilla dessert.', 'category' => 'Snack'],
            ['name' => 'Fruit Platter', 'price' => 500, 'description' => 'Seasonal fruit selection.', 'category' => 'Salad'],
            ['name' => 'BBQ Chicken Pizza (Medium)', 'price' => 950, 'description' => 'Smoky chicken pizza.', 'category' => 'Food'],
            ['name' => 'Margherita Pizza (Medium)', 'price' => 850, 'description' => 'Tomato, basil, mozzarella.', 'category' => 'Food'],
            ['name' => 'Paneer Masala', 'price' => 700, 'description' => 'Creamy paneer curry.', 'category' => 'Food'],
            ['name' => 'Bhindi Fry', 'price' => 520, 'description' => 'Crisp okra stir-fry.', 'category' => 'Food'],
            ['name' => 'Grilled Halloumi Salad', 'price' => 650, 'description' => 'Cheesy, fresh salad.', 'category' => 'Salad'],
            ['name' => 'Watermelon Mint Juice', 'price' => 260, 'description' => 'Chilled watermelon cooler.', 'category' => 'Drinks'],
            ['name' => 'Affogato', 'price' => 420, 'description' => 'Espresso over ice cream.', 'category' => 'Drinks'],
            ['name' => 'Herb Roasted Potatoes', 'price' => 380, 'description' => 'Crispy herb potatoes.', 'category' => 'Snack'],
            ['name' => 'Beef Nyama Roll', 'price' => 520, 'description' => 'Grilled beef wrap.', 'category' => 'Snack'],
            ['name' => 'Spaghetti Bolognaise', 'price' => 700, 'description' => 'Pasta with beef ragù.', 'category' => 'Food'],
            ['name' => 'Grilled Cheese Sandwich', 'price' => 380, 'description' => 'Melted cheese toastie.', 'category' => 'Snack'],
            ['name' => 'Chicken Caesar Wrap', 'price' => 550, 'description' => 'Chicken & Caesar in wrap.', 'category' => 'Snack'],
            ['name' => 'Seafood Rice', 'price' => 900, 'description' => 'Seafood-loaded rice.', 'category' => 'Food'],
            ['name' => 'Mixed Grill Platter', 'price' => 1800, 'description' => 'Assorted meats platter.', 'category' => 'Food'],
            ['name' => 'House Wings & Fries', 'price' => 900, 'description' => 'Wings with a side.', 'category' => 'Snack'],
            ['name' => 'Lemon Pepper Tilapia', 'price' => 880, 'description' => 'Zesty fish fillet.', 'category' => 'Food'],
            ['name' => 'Caprese Salad', 'price' => 560, 'description' => 'Tomato, mozzarella, basil.', 'category' => 'Salad'],
            ['name' => 'Iced Tea (Lemon)', 'price' => 220, 'description' => 'Chilled lemon tea.', 'category' => 'Drinks'],
        ];

        // Map category names to IDs once
        $categoryIds = Category::pluck('id', 'name'); // e.g. ['Food' => 4, 'Drinks' => 7, ...]

        foreach ($items as $item) {
            $categoryName = $item['category'] ?? 'Food';
            $categoryId   = $categoryIds[$categoryName] ?? $categoryIds['Food'];

            Food::create([
                'name'          => $item['name'],
                'price'         => $item['price'],
                'description'   => $item['description'],
                'food_code'     => 'FD' . Str::upper(Str::random(5)),
                'category_id'   => $categoryId,
                'restaurant_id' => random_int(1, 5),
            ]);
        }
    }
}
