<?php

namespace Database\Seeders;

use App\Services\JsonStorageService;
use Illuminate\Database\Seeder;

class BusinessDataSeeder extends Seeder
{
    protected $jsonStorage;

    public function __construct()
    {
        $this->jsonStorage = new JsonStorageService();
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Seed each data type if it doesn't exist
        if (!$this->jsonStorage->exists('b2b_companies')) {
            $this->seedB2BCompanies();
        }
        if (!$this->jsonStorage->exists('products')) {
            $this->seedProducts();
        }
        if (!$this->jsonStorage->exists('orders')) {
            $this->seedOrders();
        }
        if (!$this->jsonStorage->exists('messages')) {
            $this->seedMessages();
        }
        if (!$this->jsonStorage->exists('requests')) {
            $this->seedRequests();
        }
        if (!$this->jsonStorage->exists('product_announcements')) {
            $this->seedProductAnnouncements();
        }
        if (!$this->jsonStorage->exists('feedbacks')) {
            $this->seedFeedbacks();
        }

        $this->command->info('Business data seeded successfully!');
    }

    protected function seedB2BCompanies()
    {
        $companies = [
            [
                'name' => 'TechCorp Solutions',
                'category' => 'Technology',
                'type' => 'Client',
                'status' => 'Active',
                'amount' => '$450,000',
                'projects' => '12 projects',
                'since' => 'Since Jan 2023',
                'contact' => 'Sarah Johnson',
                'email' => 'sarah@techcorp.com',
                'phone' => '+1 (555) 123-4567',
                'address' => '123 Tech Street, San Francisco, CA 94102',
                'website' => 'www.techcorp.com',
                'description' => 'Leading technology solutions provider specializing in enterprise software and cloud infrastructure. We have been working together on multiple digital transformation projects.',
                'employees' => '500-1000',
                'founded' => '2018',
            ],
            [
                'name' => 'Global Industries',
                'category' => 'Manufacturing',
                'type' => 'Partner',
                'status' => 'Active',
                'amount' => '$650,000',
                'projects' => '18 projects',
                'since' => 'Since Mar 2022',
                'contact' => 'Michael Chen',
                'email' => 'mchen@globalind.com',
                'phone' => '+1 (555) 234-5678',
                'address' => '456 Industrial Blvd, Chicago, IL 60601',
                'website' => 'www.globalind.com',
                'description' => 'Global manufacturing leader with operations across multiple continents. Strategic partner for supply chain optimization and production automation.',
                'employees' => '1000-5000',
                'founded' => '2015',
            ],
            [
                'name' => 'Innovation Labs',
                'category' => 'Research & Development',
                'type' => 'Vendor',
                'status' => 'Active',
                'amount' => '$125,000',
                'projects' => '5 projects',
                'since' => 'Since Jul 2023',
                'contact' => 'Emily Davis',
                'email' => 'emily@innovationlabs.com',
                'phone' => '+1 (555) 345-6789',
                'address' => '789 Innovation Drive, Boston, MA 02101',
                'website' => 'www.innovationlabs.com',
                'description' => 'Cutting-edge R&D firm focused on emerging technologies and product development. Provides specialized research services and prototype development.',
                'employees' => '50-200',
                'founded' => '2020',
            ],
            [
                'name' => 'Metro Supplies Co.',
                'category' => 'Logistics',
                'type' => 'Supplier',
                'status' => 'Active',
                'amount' => '$280,000',
                'projects' => '8 projects',
                'since' => 'Since Sep 2022',
                'contact' => 'Robert Williams',
                'email' => 'rwilliams@metrosupplies.com',
                'phone' => '+1 (555) 456-7890',
                'address' => '321 Supply Chain Way, Dallas, TX 75201',
                'website' => 'www.metrosupplies.com',
                'description' => 'Reliable logistics and supply chain partner providing warehousing, distribution, and inventory management services.',
                'employees' => '200-500',
                'founded' => '2016',
            ],
            [
                'name' => 'Digital Dynamics',
                'category' => 'Digital Marketing',
                'type' => 'Client',
                'status' => 'Active',
                'amount' => '$320,000',
                'projects' => '10 projects',
                'since' => 'Since Feb 2023',
                'contact' => 'Jennifer Martinez',
                'email' => 'j.martinez@digitaldynamics.com',
                'phone' => '+1 (555) 567-8901',
                'address' => '555 Digital Avenue, Los Angeles, CA 90001',
                'website' => 'www.digitaldynamics.com',
                'description' => 'Full-service digital marketing agency helping businesses grow their online presence through SEO, social media, and content marketing.',
                'employees' => '100-500',
                'founded' => '2019',
            ],
            [
                'name' => 'CloudTech Partners',
                'category' => 'Cloud Infrastructure',
                'type' => 'Partner',
                'status' => 'Active',
                'amount' => '$580,000',
                'projects' => '15 projects',
                'since' => 'Since Apr 2022',
                'contact' => 'David Thompson',
                'email' => 'd.thompson@cloudtech.com',
                'phone' => '+1 (555) 678-9012',
                'address' => '777 Cloud Boulevard, Seattle, WA 98101',
                'website' => 'www.cloudtech.com',
                'description' => 'Enterprise cloud solutions provider specializing in AWS, Azure, and GCP migrations. Strategic partner for cloud infrastructure projects.',
                'employees' => '300-1000',
                'founded' => '2017',
            ],
            [
                'name' => 'Finance First Group',
                'category' => 'Financial Services',
                'type' => 'Client',
                'status' => 'Active',
                'amount' => '$420,000',
                'projects' => '9 projects',
                'since' => 'Since Jun 2023',
                'contact' => 'Lisa Anderson',
                'email' => 'l.anderson@financefirst.com',
                'phone' => '+1 (555) 789-0123',
                'address' => '888 Financial Plaza, New York, NY 10001',
                'website' => 'www.financefirst.com',
                'description' => 'Leading financial advisory firm providing investment management, consulting, and fintech solutions for businesses.',
                'employees' => '200-500',
                'founded' => '2018',
            ],
            [
                'name' => 'Green Energy Solutions',
                'category' => 'Renewable Energy',
                'type' => 'Partner',
                'status' => 'Active',
                'amount' => '$380,000',
                'projects' => '7 projects',
                'since' => 'Since Aug 2023',
                'contact' => 'James Wilson',
                'email' => 'j.wilson@greenenergy.com',
                'phone' => '+1 (555) 890-1234',
                'address' => '999 Solar Street, Denver, CO 80201',
                'website' => 'www.greenenergy.com',
                'description' => 'Renewable energy company focused on solar and wind power solutions. Collaborative partner for sustainable energy initiatives.',
                'employees' => '150-300',
                'founded' => '2019',
            ],
            [
                'name' => 'DataFlow Systems',
                'category' => 'Data Analytics',
                'type' => 'Vendor',
                'status' => 'Active',
                'amount' => '$195,000',
                'projects' => '6 projects',
                'since' => 'Since May 2023',
                'contact' => 'Maria Garcia',
                'email' => 'm.garcia@dataflow.com',
                'phone' => '+1 (555) 901-2345',
                'address' => '111 Data Center Road, Austin, TX 78701',
                'website' => 'www.dataflow.com',
                'description' => 'Advanced data analytics and business intelligence solutions provider. Delivers actionable insights through data science and machine learning.',
                'employees' => '80-200',
                'founded' => '2020',
            ],
            [
                'name' => 'SecureNet Technologies',
                'category' => 'Cybersecurity',
                'type' => 'Vendor',
                'status' => 'Active',
                'amount' => '$275,000',
                'projects' => '11 projects',
                'since' => 'Since Oct 2022',
                'contact' => 'Thomas Brown',
                'email' => 't.brown@securenet.com',
                'phone' => '+1 (555) 012-3456',
                'address' => '222 Security Lane, Washington, DC 20001',
                'website' => 'www.securenet.com',
                'description' => 'Cybersecurity experts providing threat detection, vulnerability assessment, and security consulting services for enterprise clients.',
                'employees' => '120-250',
                'founded' => '2019',
            ],
        ];

        foreach ($companies as $company) {
            $this->jsonStorage->create('b2b_companies', $company);
        }
    }

    protected function seedProducts()
    {
        $products = [
            [
                'name' => 'Enterprise Software License',
                'category' => 'Software',
                'price' => '$12,500',
                'stock' => 45,
                'status' => 'Active',
                'statusColor' => 'bg-green-500/20 text-green-400 border border-green-500/30',
                'sales' => 128,
            ],
            [
                'name' => 'Cloud Infrastructure Package',
                'category' => 'Cloud Services',
                'price' => '$8,900',
                'stock' => 23,
                'status' => 'Active',
                'statusColor' => 'bg-green-500/20 text-green-400 border border-green-500/30',
                'sales' => 89,
            ],
            [
                'name' => 'API Integration Service',
                'category' => 'Services',
                'price' => '$3,200',
                'stock' => 12,
                'status' => 'Low Stock',
                'statusColor' => 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30',
                'sales' => 156,
            ],
            [
                'name' => 'Business Analytics Tool',
                'category' => 'Software',
                'price' => '$5,750',
                'stock' => 0,
                'status' => 'Out of Stock',
                'statusColor' => 'bg-red-500/20 text-red-400 border border-red-500/30',
                'sales' => 203,
            ],
            [
                'name' => 'Marketing Automation Suite',
                'category' => 'Software',
                'price' => '$9,300',
                'stock' => 67,
                'status' => 'Active',
                'statusColor' => 'bg-green-500/20 text-green-400 border border-green-500/30',
                'sales' => 94,
            ],
            [
                'name' => 'Security Compliance Package',
                'category' => 'Services',
                'price' => '$6,500',
                'stock' => 8,
                'status' => 'Low Stock',
                'statusColor' => 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30',
                'sales' => 72,
            ],
        ];

        foreach ($products as $product) {
            $this->jsonStorage->create('products', $product);
        }
    }

    protected function seedOrders()
    {
        $orders = [
            [
                'id' => '#ORD-2024-001',
                'order_id' => '#ORD-2024-001',
                'customer' => 'TechCorp Solutions',
                'product' => 'Enterprise Software License',
                'quantity' => 1,
                'amount' => '$12,500',
                'status' => 'Completed',
                'statusColor' => 'bg-green-500/20 text-green-400 border border-green-500/30',
                'date' => '15.11.2024',
            ],
            [
                'id' => '#ORD-2024-002',
                'order_id' => '#ORD-2024-002',
                'customer' => 'Global Industries',
                'product' => 'Cloud Infrastructure Package',
                'quantity' => 1,
                'amount' => '$8,900',
                'status' => 'Pending',
                'statusColor' => 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30',
                'date' => '14.11.2024',
            ],
            [
                'id' => '#ORD-2024-003',
                'order_id' => '#ORD-2024-003',
                'customer' => 'Innovation Labs',
                'product' => 'API Integration Service',
                'quantity' => 1,
                'amount' => '$3,200',
                'status' => 'Processing',
                'statusColor' => 'bg-blue-500/20 text-blue-400 border border-blue-500/30',
                'date' => '13.11.2024',
            ],
            [
                'id' => '#ORD-2024-004',
                'order_id' => '#ORD-2024-004',
                'customer' => 'Metro Supplies Co.',
                'product' => 'Business Analytics Tool',
                'quantity' => 1,
                'amount' => '$5,750',
                'status' => 'Completed',
                'statusColor' => 'bg-green-500/20 text-green-400 border border-green-500/30',
                'date' => '12.11.2024',
            ],
            [
                'id' => '#ORD-2024-005',
                'order_id' => '#ORD-2024-005',
                'customer' => 'Digital Dynamics',
                'product' => 'Marketing Automation Suite',
                'quantity' => 1,
                'amount' => '$9,300',
                'status' => 'Cancelled',
                'statusColor' => 'bg-red-500/20 text-red-400 border border-red-500/30',
                'date' => '11.11.2024',
            ],
        ];

        foreach ($orders as $order) {
            $this->jsonStorage->create('orders', $order);
        }
    }

    protected function seedMessages()
    {
        $messages = [
            [
                'sender' => 'TechCorp Solutions',
                'subject' => 'Project Update',
                'message' => 'Looking forward to our next meeting.',
                'time' => '10:32 AM',
                'read' => false,
                'priority' => 'normal',
            ],
            [
                'sender' => 'Global Industries',
                'subject' => 'Thanks',
                'message' => 'Thanks for the update on the project.',
                'time' => 'Yesterday',
                'read' => false,
                'priority' => 'normal',
            ],
        ];

        foreach ($messages as $message) {
            $this->jsonStorage->create('messages', $message);
        }
    }

    protected function seedRequests()
    {
        $requests = [
            [
                'id' => '#REQ-2024-001',
                'request_id' => '#REQ-2024-001',
                'type' => 'Partnership',
                'company' => 'TechVision Inc',
                'requester' => 'TechVision Inc',
                'description' => 'We are interested in forming a strategic partnership for mobile app development projects.',
                'message' => 'We are interested in forming a strategic partnership for mobile app development projects.',
                'status' => 'Pending',
                'statusColor' => 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30',
                'date' => '15.11.2024',
                'priority' => 'high',
                'category' => 'Software Development',
            ],
            [
                'id' => '#REQ-2024-002',
                'request_id' => '#REQ-2024-002',
                'type' => 'Collaboration',
                'company' => 'DataFlow Systems',
                'requester' => 'DataFlow Systems',
                'description' => 'Proposing a collaboration on enterprise cloud solutions combining our analytics expertise.',
                'message' => 'Proposing a collaboration on enterprise cloud solutions combining our analytics expertise.',
                'status' => 'Approved',
                'statusColor' => 'bg-green-500/20 text-green-400 border border-green-500/30',
                'date' => '12.11.2024',
                'priority' => 'medium',
                'category' => 'Data Analytics',
            ],
            [
                'id' => '#REQ-2024-003',
                'request_id' => '#REQ-2024-003',
                'type' => 'Partnership',
                'company' => 'CloudTech Partners',
                'requester' => 'CloudTech Partners',
                'description' => 'Seeking partnership opportunities in cloud infrastructure and managed services.',
                'message' => 'Seeking partnership opportunities in cloud infrastructure and managed services.',
                'status' => 'Pending',
                'statusColor' => 'bg-yellow-500/20 text-yellow-400 border border-yellow-500/30',
                'date' => '10.11.2024',
                'priority' => 'high',
                'category' => 'Cloud Infrastructure',
            ],
            [
                'id' => '#REQ-2024-004',
                'request_id' => '#REQ-2024-004',
                'type' => 'Collaboration',
                'company' => 'Creative Studios Ltd',
                'requester' => 'Creative Studios Ltd',
                'description' => 'Interested in collaborating on design and marketing projects.',
                'message' => 'Interested in collaborating on design and marketing projects.',
                'status' => 'Rejected',
                'statusColor' => 'bg-red-500/20 text-red-400 border border-red-500/30',
                'date' => '08.11.2024',
                'priority' => 'low',
                'category' => 'Design & Marketing',
            ],
        ];

        foreach ($requests as $request) {
            $this->jsonStorage->create('requests', $request);
        }
    }

    protected function seedProductAnnouncements()
    {
        $announcements = [
            [
                'id' => '#ANN-2024-001',
                'company' => 'TechCorp Solutions',
                'product' => 'Enterprise AI Platform',
                'description' => 'Advanced AI-powered enterprise solution for automation and data analytics. Perfect for large-scale businesses.',
                'price' => '$45,000',
                'category' => 'Software',
                'status' => 'Active',
                'statusColor' => 'bg-green-500/20 text-green-400 border border-green-500/30',
                'date' => '18.11.2024',
                'views' => 245,
                'interests' => 12,
            ],
            [
                'id' => '#ANN-2024-002',
                'company' => 'Global Industries',
                'product' => 'Smart Manufacturing Equipment',
                'description' => 'IoT-enabled manufacturing equipment with real-time monitoring and predictive maintenance capabilities.',
                'price' => '$125,000',
                'category' => 'Hardware',
                'status' => 'Active',
                'statusColor' => 'bg-green-500/20 text-green-400 border border-green-500/30',
                'date' => '17.11.2024',
                'views' => 189,
                'interests' => 8,
            ],
            [
                'id' => '#ANN-2024-003',
                'company' => 'Digital Dynamics',
                'product' => 'Marketing Automation Suite',
                'description' => 'Complete marketing automation platform with CRM integration, email campaigns, and analytics dashboard.',
                'price' => '$8,500',
                'category' => 'Software',
                'status' => 'Active',
                'statusColor' => 'bg-green-500/20 text-green-400 border border-green-500/30',
                'date' => '16.11.2024',
                'views' => 312,
                'interests' => 18,
            ],
            [
                'id' => '#ANN-2024-004',
                'company' => 'CloudTech Partners',
                'product' => 'Cloud Migration Services',
                'description' => 'Professional cloud migration services for AWS, Azure, and GCP. Includes consultation and implementation.',
                'price' => 'Custom',
                'category' => 'Services',
                'status' => 'Active',
                'statusColor' => 'bg-green-500/20 text-green-400 border border-green-500/30',
                'date' => '15.11.2024',
                'views' => 156,
                'interests' => 6,
            ],
            [
                'id' => '#ANN-2024-005',
                'company' => 'Innovation Labs',
                'product' => 'R&D Consulting Services',
                'description' => 'Cutting-edge research and development consulting for emerging technologies. Specialized in prototype development and innovation strategies.',
                'price' => '$15,000',
                'category' => 'Consulting',
                'status' => 'Active',
                'statusColor' => 'bg-green-500/20 text-green-400 border border-green-500/30',
                'date' => '14.11.2024',
                'views' => 198,
                'interests' => 9,
            ],
        ];

        foreach ($announcements as $announcement) {
            $this->jsonStorage->create('product_announcements', $announcement);
        }
    }

    protected function seedFeedbacks()
    {
        $feedbacks = [
            [
                'id' => '#FB-2024-001',
                'announcement_id' => '#ANN-2024-001',
                'company' => 'TechCorp Solutions',
                'product' => 'Enterprise AI Platform',
                'user' => 'John Smith',
                'user_company' => 'ABC Corporation',
                'rating' => 5,
                'comment' => 'Excellent product! The AI platform has significantly improved our workflow automation. Highly recommended for enterprise solutions.',
                'date' => '19.11.2024',
                'verified' => true,
            ],
            [
                'id' => '#FB-2024-002',
                'announcement_id' => '#ANN-2024-002',
                'company' => 'Global Industries',
                'product' => 'Smart Manufacturing Equipment',
                'user' => 'Sarah Johnson',
                'user_company' => 'Manufacturing Plus',
                'rating' => 4,
                'comment' => 'Great equipment with reliable performance. The IoT features are impressive and help us monitor production in real-time.',
                'date' => '18.11.2024',
                'verified' => true,
            ],
            [
                'id' => '#FB-2024-003',
                'announcement_id' => '#ANN-2024-003',
                'company' => 'Digital Dynamics',
                'product' => 'Marketing Automation Suite',
                'user' => 'Michael Chen',
                'user_company' => 'Marketing Pro',
                'rating' => 5,
                'comment' => 'Outstanding marketing automation tool. The CRM integration is seamless and the analytics dashboard provides valuable insights.',
                'date' => '17.11.2024',
                'verified' => true,
            ],
        ];

        foreach ($feedbacks as $feedback) {
            $this->jsonStorage->create('feedbacks', $feedback);
        }
    }
}
