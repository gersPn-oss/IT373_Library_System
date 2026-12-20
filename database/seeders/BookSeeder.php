<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Add or refresh the curated sample collection without deleting library records.
     */
    public function run(): void
    {
        $books = [
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'David Thomas and Andrew Hunt',
                'isbn' => '9780135957059',
                'category' => 'Information Technology',
                'year' => 2019,
                'description' => 'A practical guide to software craftsmanship, problem solving, and building adaptable systems.',
                'shelf_location' => 'IT-A01',
            ],
            [
                'title' => 'Clean Code',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'category' => 'Information Technology',
                'year' => 2008,
                'description' => 'Principles and examples for writing readable, maintainable software.',
                'shelf_location' => 'IT-A02',
            ],
            [
                'title' => 'Code Complete',
                'author' => 'Steve McConnell',
                'isbn' => '9780735619678',
                'category' => 'Information Technology',
                'year' => 2004,
                'description' => 'A broad reference to construction practices, design, debugging, and software quality.',
                'shelf_location' => 'IT-A03',
            ],
            [
                'title' => 'Introduction to Algorithms',
                'author' => 'Thomas H. Cormen, Charles E. Leiserson, Ronald L. Rivest, and Clifford Stein',
                'isbn' => '9780262046305',
                'category' => 'Computer Science',
                'year' => 2022,
                'description' => 'A comprehensive textbook covering algorithm design, analysis, and core data structures.',
                'shelf_location' => 'CS-B01',
            ],
            [
                'title' => 'Computer Systems: A Programmer’s Perspective',
                'author' => 'Randal E. Bryant and David R. O’Hallaron',
                'isbn' => '9780134092669',
                'category' => 'Computer Science',
                'year' => 2015,
                'description' => 'An introduction to how computer systems execute programs, manage memory, and communicate.',
                'shelf_location' => 'CS-B02',
            ],
            [
                'title' => 'Artificial Intelligence: A Modern Approach',
                'author' => 'Stuart Russell and Peter Norvig',
                'isbn' => '9780134610993',
                'category' => 'Computer Science',
                'year' => 2020,
                'description' => 'A textbook survey of intelligent agents, search, learning, reasoning, and AI applications.',
                'shelf_location' => 'CS-B03',
            ],
            [
                'title' => 'Designing Data-Intensive Applications',
                'author' => 'Martin Kleppmann',
                'isbn' => '9781449373320',
                'category' => 'Computer Science',
                'year' => 2017,
                'description' => 'An engineering guide to reliable, scalable, and maintainable data systems.',
                'shelf_location' => 'CS-B04',
            ],
            [
                'title' => 'Pride and Prejudice',
                'author' => 'Jane Austen',
                'isbn' => '9780141439518',
                'category' => 'Literature',
                'year' => 1813,
                'description' => 'A classic novel of family, first impressions, and social expectations in Regency England.',
                'shelf_location' => 'LIT-C01',
            ],
            [
                'title' => 'Nineteen Eighty-Four',
                'author' => 'George Orwell',
                'isbn' => '9780451524935',
                'category' => 'Literature',
                'year' => 1949,
                'description' => 'A dystopian novel about surveillance, state power, language, and individual freedom.',
                'shelf_location' => 'LIT-C02',
            ],
            [
                'title' => 'To Kill a Mockingbird',
                'author' => 'Harper Lee',
                'isbn' => '9780061120084',
                'category' => 'Literature',
                'year' => 1960,
                'description' => 'A coming-of-age story exploring justice, empathy, and community in the American South.',
                'shelf_location' => 'LIT-C03',
            ],
            [
                'title' => 'A Brief History of Time',
                'author' => 'Stephen Hawking',
                'isbn' => '9780553380163',
                'category' => 'Science',
                'year' => 1988,
                'description' => 'An accessible introduction to cosmology, black holes, time, and the origins of the universe.',
                'shelf_location' => 'SCI-D01',
            ],
            [
                'title' => 'Cosmos',
                'author' => 'Carl Sagan',
                'isbn' => '9780345539434',
                'category' => 'Science',
                'year' => 1980,
                'description' => 'A wide-ranging tour of astronomy, scientific discovery, and humanity’s place in the universe.',
                'shelf_location' => 'SCI-D02',
            ],
            [
                'title' => 'The Selfish Gene',
                'author' => 'Richard Dawkins',
                'isbn' => '9780198788607',
                'category' => 'Science',
                'year' => 1976,
                'description' => 'An influential account of evolution that explains natural selection through gene-centered ideas.',
                'shelf_location' => 'SCI-D03',
            ],
            [
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'isbn' => '9780062316097',
                'category' => 'History',
                'year' => 2011,
                'description' => 'A broad narrative of human history, from early humans to modern societies.',
                'shelf_location' => 'HIS-E01',
            ],
            [
                'title' => 'Guns, Germs, and Steel',
                'author' => 'Jared Diamond',
                'isbn' => '9780393354324',
                'category' => 'History',
                'year' => 1997,
                'description' => 'A geographic and environmental argument about the unequal development of human societies.',
                'shelf_location' => 'HIS-E02',
            ],
            [
                'title' => 'The Silk Roads',
                'author' => 'Peter Frankopan',
                'isbn' => '9781101912379',
                'category' => 'History',
                'year' => 2015,
                'description' => 'A history of the networks and regions connecting Europe, Asia, and the wider world.',
                'shelf_location' => 'HIS-E03',
            ],
            [
                'title' => 'The Joy of x',
                'author' => 'Steven Strogatz',
                'isbn' => '9780544105850',
                'category' => 'Mathematics',
                'year' => 2012,
                'description' => 'An inviting tour of mathematical ideas and their connections to everyday life.',
                'shelf_location' => 'MAT-F01',
            ],
            [
                'title' => 'How Not to Be Wrong',
                'author' => 'Jordan Ellenberg',
                'isbn' => '9780143127536',
                'category' => 'Mathematics',
                'year' => 2014,
                'description' => 'A lively exploration of how mathematical thinking helps interpret ordinary decisions and public life.',
                'shelf_location' => 'MAT-F02',
            ],
            [
                'title' => 'The Hobbit',
                'author' => 'J. R. R. Tolkien',
                'isbn' => '9780547928227',
                'category' => 'Fiction',
                'year' => 1937,
                'description' => 'Bilbo Baggins leaves home on an adventure involving dwarves, a dragon, and a dangerous journey.',
                'shelf_location' => 'FIC-G01',
            ],
            [
                'title' => 'The Name of the Wind',
                'author' => 'Patrick Rothfuss',
                'isbn' => '9780756404741',
                'category' => 'Fiction',
                'year' => 2007,
                'description' => 'A fantasy novel following Kvothe’s life, education, and search for the truth behind old legends.',
                'shelf_location' => 'FIC-G02',
            ],
            [
                'title' => 'The Book Thief',
                'author' => 'Markus Zusak',
                'isbn' => '9780375842207',
                'category' => 'Fiction',
                'year' => 2005,
                'description' => 'A young girl discovers the power of books and friendship in wartime Germany.',
                'shelf_location' => 'FIC-G03',
            ],
            [
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'isbn' => '9780735211292',
                'category' => 'Personal Development',
                'year' => 2018,
                'description' => 'A practical framework for building helpful habits through small, repeatable changes.',
                'shelf_location' => 'PD-H01',
            ],
            [
                'title' => 'Thinking, Fast and Slow',
                'author' => 'Daniel Kahneman',
                'isbn' => '9780374533557',
                'category' => 'Personal Development',
                'year' => 2011,
                'description' => 'An account of fast and deliberate thinking and how each shapes judgment and decisions.',
                'shelf_location' => 'PD-H02',
            ],
            [
                'title' => 'Deep Work',
                'author' => 'Cal Newport',
                'isbn' => '9781455586691',
                'category' => 'Personal Development',
                'year' => 2016,
                'description' => 'A case for focused work and practical strategies to reduce distraction and strengthen attention.',
                'shelf_location' => 'PD-H03',
            ],
            [
                'title' => 'Mindset',
                'author' => 'Carol S. Dweck',
                'isbn' => '9780345472328',
                'category' => 'Personal Development',
                'year' => 2006,
                'description' => 'A discussion of how beliefs about ability influence learning, persistence, and growth.',
                'shelf_location' => 'PD-H04',
            ],
        ];

        foreach ($books as $bookData) {
            $category = Category::firstOrCreate(['name' => $bookData['category']]);
            unset($bookData['category']);
            $bookData['category_id'] = $category->id;
            $coverIds = [
                '9780135957059' => 10143650,
                '9780132350884' => 8065615,
                '9780735619678' => 461500,
            ];
            $bookData['cover'] = isset($coverIds[$bookData['isbn']])
                ? 'https://covers.openlibrary.org/b/id/'.$coverIds[$bookData['isbn']].'-L.jpg'
                : 'https://covers.openlibrary.org/b/isbn/'.$bookData['isbn'].'-L.jpg?default=false';
            $bookData['total_copies'] = 3;
            $bookData['available_copies'] = 3;
            $bookData['condition'] = 'good';

            $book = Book::query()
                ->where('isbn', $bookData['isbn'])
                ->orWhere(function ($query) use ($bookData): void {
                    $query->where('title', $bookData['title'])
                        ->where('author', $bookData['author']);
                })
                ->first() ?? new Book;

            if ($book->exists) {
                $missingFields = array_filter(
                    $bookData,
                    static fn (mixed $value, string $key): bool => $book->{$key} === null,
                    ARRAY_FILTER_USE_BOTH,
                );
                $book->fill($missingFields)->save();

                continue;
            }

            $book->fill($bookData)->save();
        }
    }
}
