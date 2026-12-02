SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


CREATE TABLE `ai_service` (
  `ServiceID` int(11) NOT NULL,
  `ServiceName` varchar(120) NOT NULL,
  `Description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `ai_service` (`ServiceID`, `ServiceName`, `Description`) VALUES
(1, 'Custom Predictive Model Development', 'End-to-end training and evaluation of custom machine learning models'),
(2, 'RAG & Document Q&A System', 'Retrieval-Augmented Generation chatbot over enterprise PDFs and databases'),
(3, 'Automated Invoice & Receipt OCR', 'Optical character recognition pipeline to extract structured data from documents'),
(4, 'Customer Support AI Agent', '24/7 intelligent support bot integrated with web and messaging channels'),
(5, 'Fraud & Anomaly Detection Engine', 'Real-time transaction monitoring to flag unusual patterns'),
(6, 'Product Defect Visual Inspection', 'Computer vision quality control system for manufacturing lines'),
(7, 'Sales & Inventory Forecasting', 'Time-series forecasting models for demand planning and stock optimization'),
(8, 'Voice Transcription & Analytics', 'Speech-to-text conversion with call summary and sentiment tagging'),
(9, 'Recommendation System', 'Personalized product or content recommendation engine'),
(10, 'AI Model Deployment & Monitoring', 'Productionizing trained models with APIs, Docker, and drift alerts');


CREATE TABLE `ai_skill` (
  `SkillID` int(11) NOT NULL,
  `SkillName` varchar(100) NOT NULL,
  `Description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `ai_skill` (`SkillID`, `SkillName`, `Description`) VALUES
(1, 'Machine Learning', 'Supervised and unsupervised predictive modeling using Python and scikit-learn'),
(2, 'Natural Language Processing', 'Text classification, sentiment analysis, summarization, and language models'),
(3, 'Computer Vision', 'Image recognition, object detection, OCR, and video analytics'),
(4, 'Deep Learning', 'Neural networks, CNNs, RNNs, and transformers using PyTorch or TensorFlow'),
(5, 'Generative AI', 'LLM fine-tuning, RAG pipelines, and prompt engineering'),
(6, 'Data Science', 'Exploratory data analysis, statistical modeling, and data visualization'),
(7, 'Chatbot Development', 'Conversational AI assistants and customer support automation'),
(8, 'Speech Recognition', 'Automatic speech recognition and voice-to-text processing'),
(9, 'Time Series Forecasting', 'Demand forecasting, anomaly detection, and financial trend prediction'),
(10, 'MLOps', 'Model deployment, CI/CD pipelines, monitoring, and containerization');


CREATE TABLE `assignment` (
  `AssignmentID` int(11) NOT NULL,
  `ProposalID` int(11) NOT NULL,
  `StartDate` date NOT NULL,
  `EndDate` date DEFAULT NULL,
  `Status` varchar(30) NOT NULL DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `assignment` (`AssignmentID`, `ProposalID`, `StartDate`, `EndDate`, `Status`) VALUES
(1, 2, '2026-11-03', NULL, 'Active'),
(2, 4, '2026-10-12', '2026-11-15', 'Completed'),
(3, 6, '2026-11-07', NULL, 'Active'),
(4, 8, '2026-10-14', '2026-11-18', 'Completed'),
(5, 10, '2026-11-13', NULL, 'Active'),
(6, 1, '2026-11-04', NULL, 'On Hold'),
(7, 3, '2026-11-05', NULL, 'Active'),
(8, 5, '2026-11-07', NULL, 'Active'),
(9, 7, '2026-11-09', NULL, 'Active'),
(10, 9, '2026-11-11', NULL, 'Active'),
(11, 12, '2026-11-27', NULL, 'Active');


CREATE TABLE `client` (
  `ClientID` int(11) NOT NULL,
  `ClientName` varchar(100) NOT NULL,
  `Email` varchar(120) NOT NULL,
  `Password` varchar(255) NOT NULL DEFAULT '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  `Phone` varchar(20) NOT NULL,
  `OrganizationName` varchar(120) DEFAULT NULL,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `client` (`ClientID`, `ClientName`, `Email`, `Password`, `Phone`, `OrganizationName`, `CreatedAt`) VALUES
(1, 'Kasun Perera', 'kasun.perera@lankatech.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94771234501', 'LankaTech Solutions', '2026-11-27 05:23:18'),
(2, 'Nimali Silva', 'nimali.silva@ceylonretail.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94771234502', 'Ceylon Retail Group', '2026-11-27 05:23:18'),
(3, 'Dilshan Fernando', 'dilshan@medicareai.io', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94771234503', 'MediCare AI', '2026-11-27 05:23:18'),
(4, 'Tharindu Jayawardena', 'tharindu@finpulse.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94771234504', 'FinPulse Analytics', '2026-11-27 05:23:18'),
(5, 'Sachini Wijesinghe', 'sachini@edusmart.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94771234505', 'EduSmart Lanka', '2026-11-27 05:23:18'),
(6, 'Roshan Gunasekara', 'roshan@agrosense.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94771234506', 'AgroSense Innovations', '2026-11-27 05:23:18'),
(7, 'Ayesha Rathnayake', 'ayesha@travelmate.ai', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94771234507', 'TravelMate AI', '2026-11-27 05:23:18'),
(8, 'Kavindu Bandara', 'kavindu@logixflow.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94771234508', 'LogixFlow Systems', '2026-11-27 05:23:18'),
(9, 'Dinithi Senanayake', 'dinithi@carebot.org', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94771234509', 'CareBot Foundation', '2026-11-27 05:23:18'),
(10, 'Shehan Madushanka', 'shehan@smartgrid.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94771234510', 'SmartGrid Energy', '2026-11-27 05:23:18'),
(11, 'Misheni', 'misheniaraksha@gmail.com', '$2y$10$UwhfzWb4a/.abSrnnlU19OgQSmgi9q0j7giS1qAjaLbFXiz5HvZe.', '0712281099', 'Misheni', '2026-11-27 12:11:15');


CREATE TABLE `client_payment_account` (
  `AccountID` int(11) NOT NULL,
  `ClientID` int(11) NOT NULL,
  `PaymentMethod` varchar(50) NOT NULL,
  `AccountDetails` varchar(150) NOT NULL,
  `Balance` decimal(10,2) NOT NULL DEFAULT 5000.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `freelancer` (
  `FreelancerID` int(11) NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(120) NOT NULL,
  `Password` varchar(255) NOT NULL DEFAULT '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  `Phone` varchar(20) NOT NULL,
  `Location` varchar(100) NOT NULL,
  `WalletBalance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `freelancer` (`FreelancerID`, `Name`, `Email`, `Password`, `Phone`, `Location`, `WalletBalance`, `CreatedAt`) VALUES
(1, 'Amila Dissanayake', 'amila.ml@aistudio.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94712234501', 'Colombo', 0.00, '2026-11-27 05:23:18'),
(2, 'Sanduni Herath', 'sanduni.nlp@aistudio.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94712234502', 'Kandy', 0.00, '2026-11-27 05:23:18'),
(3, 'Lahiru Rajapaksha', 'lahiru.cv@aistudio.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94712234503', 'Galle', 0.00, '2026-11-27 05:23:18'),
(4, 'Hashini Karunaratne', 'hashini.genai@aistudio.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94712234504', 'Colombo', 0.00, '2026-11-27 05:23:18'),
(5, 'Nuwan Kumara', 'nuwan.ds@aistudio.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94712234505', 'Negombo', 0.00, '2026-11-27 05:23:18'),
(6, 'Malithi Samarasinghe', 'malithi.ai@aistudio.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94712234506', 'Matara', 0.00, '2026-11-27 05:23:18'),
(7, 'Chathura Ekanayake', 'chathura.dl@aistudio.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94712234507', 'Jaffna', 0.00, '2026-11-27 05:23:18'),
(8, 'Ishara Gunawardena', 'ishara.bot@aistudio.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94712234508', 'Kurunegala', 0.00, '2026-11-27 05:23:18'),
(9, 'Pradeep Rathnayake', 'pradeep.mlops@aistudio.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94712234509', 'Ratnapura', 0.00, '2026-11-27 05:23:18'),
(10, 'Thilini Peiris', 'thilini.voice@aistudio.lk', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '+94712234510', 'Moratuwa', 0.00, '2026-11-27 05:23:18'),
(11, 'Sanjani Sathsarani', 'sanjanisathsarani625@gmail.com', '$2y$10$Yi682I3/7ps4tK64ewhTqO3CKgIcHuaBLX8wCdwuRyMd1WRw8KZde', '+94722301060', 'Kurunegala', 0.00, '2026-11-27 11:43:55');


CREATE TABLE `freelancer_service` (
  `FreelancerID` int(11) NOT NULL,
  `ServiceID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `freelancer_service` (`FreelancerID`, `ServiceID`) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 2),
(5, 5),
(6, 7),
(7, 6),
(8, 4),
(9, 10),
(10, 8),
(11, 1);


CREATE TABLE `freelancer_skill` (
  `FreelancerID` int(11) NOT NULL,
  `SkillID` int(11) NOT NULL,
  `ProficiencyLevel` varchar(30) NOT NULL DEFAULT 'Intermediate'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `freelancer_skill` (`FreelancerID`, `SkillID`, `ProficiencyLevel`) VALUES
(1, 1, 'Expert'),
(1, 6, 'Advanced'),
(2, 2, 'Expert'),
(2, 7, 'Advanced'),
(3, 3, 'Expert'),
(4, 5, 'Expert'),
(5, 6, 'Expert'),
(6, 9, 'Advanced'),
(7, 4, 'Expert'),
(8, 7, 'Expert'),
(11, 7, 'Beginner');


CREATE TABLE `freelancer_withdrawal` (
  `WithdrawalID` int(11) NOT NULL,
  `FreelancerID` int(11) NOT NULL,
  `Amount` decimal(10,2) NOT NULL,
  `BankName` varchar(100) NOT NULL,
  `AccountHolder` varchar(100) NOT NULL,
  `AccountNumber` varchar(50) NOT NULL,
  `BranchCode` varchar(50) DEFAULT NULL,
  `WithdrawalDate` date NOT NULL,
  `Status` varchar(30) NOT NULL DEFAULT 'Processed'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


CREATE TABLE `payment` (
  `PaymentID` int(11) NOT NULL,
  `AssignmentID` int(11) NOT NULL,
  `Amount` decimal(10,2) NOT NULL,
  `PaymentMethod` varchar(50) NOT NULL DEFAULT 'Credit/Debit Card',
  `PaymentDetails` varchar(150) DEFAULT NULL,
  `PaymentDate` date NOT NULL,
  `PaymentStatus` varchar(30) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `payment` (`PaymentID`, `AssignmentID`, `Amount`, `PaymentMethod`, `PaymentDetails`, `PaymentDate`, `PaymentStatus`) VALUES
(1, 2, 1375.00, 'Credit/Debit Card', NULL, '2026-10-12', 'Completed'),
(2, 2, 1375.00, 'Credit/Debit Card', NULL, '2026-11-15', 'Completed'),
(3, 4, 1025.00, 'Credit/Debit Card', NULL, '2026-10-14', 'Completed'),
(4, 4, 1025.00, 'Credit/Debit Card', NULL, '2026-11-18', 'Completed'),
(5, 1, 1075.00, 'Credit/Debit Card', NULL, '2026-11-03', 'Completed'),
(6, 3, 1175.00, 'Credit/Debit Card', NULL, '2026-11-07', 'Completed'),
(7, 5, 1550.00, 'Credit/Debit Card', NULL, '2026-11-13', 'Completed'),
(8, 6, 500.00, 'Credit/Debit Card', NULL, '2026-11-05', 'Pending'),
(9, 7, 1000.00, 'Credit/Debit Card', NULL, '2026-11-06', 'Pending'),
(10, 8, 750.00, 'Credit/Debit Card', NULL, '2026-11-08', 'Pending'),
(11, 11, 3500.00, 'Credit/Debit Card', NULL, '2026-11-29', 'Completed');


CREATE TABLE `project` (
  `ProjectID` int(11) NOT NULL,
  `ClientID` int(11) NOT NULL,
  `ProjectTitle` varchar(150) NOT NULL,
  `Description` text NOT NULL,
  `Budget` decimal(10,2) NOT NULL,
  `Status` varchar(30) NOT NULL DEFAULT 'Open',
  `CreatedAt` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `project` (`ProjectID`, `ClientID`, `ProjectTitle`, `Description`, `Budget`, `Status`, `CreatedAt`) VALUES
(1, 1, 'Customer Churn Prediction Model', 'Build a ML model to predict telecom and enterprise customer churn.', 1800.00, 'Open', '2026-11-27 05:23:19'),
(2, 2, 'Sinhala & English Support Chatbot', 'Create an AI assistant to answer customer queries on an e-commerce site.', 2200.00, 'In Progress', '2026-11-27 05:23:19'),
(3, 3, 'Medical Scan Image Classifier', 'Develop a deep learning model to assist preliminary scan screening.', 3500.00, 'Open', '2026-11-27 05:23:19'),
(4, 4, 'Credit Card Fraud Detection', 'Real-time anomaly detection pipeline for financial transactions.', 2800.00, 'Completed', '2026-11-27 05:23:19'),
(5, 5, 'Automated Quiz & Essay Grader', 'NLP tool to assist teachers with short-answer evaluation.', 1600.00, 'Open', '2026-11-27 05:23:19'),
(6, 6, 'Crop Disease Detection from Leaf Photos', 'Computer vision mobile backend to identify plant diseases.', 2400.00, 'In Progress', '2026-11-27 05:23:19'),
(7, 7, 'AI Itinerary Planner for Tourists', 'Generative AI travel assistant recommending custom Sri Lanka itineraries.', 1950.00, 'Open', '2026-11-27 05:23:19'),
(8, 8, 'Warehouse Demand Forecasting', 'Forecast weekly inventory demand across regional distribution centers.', 2100.00, 'Completed', '2026-11-27 05:23:19'),
(9, 9, 'Mental Health Helpline Triage Bot', 'Empathetic conversational triage assistant with escalation rules.', 2600.00, 'Open', '2026-11-27 05:23:19'),
(10, 10, 'Smart Grid Load Forecasting', 'Predict peak electricity demand using historical weather and usage data.', 3200.00, 'In Progress', '2026-11-27 05:23:19'),
(11, 11, 'AI Chest X-Ray Triage and Anomaly Detection System', 'Seeking a machine learning engineer to develop a deep learning model that analyzes anonymized chest X-ray images to flag potential anomalies for radiologist review. The system must include confidence scoring, heatmap visualizations (Grad-CAM), and a secure REST API for integration with our clinical dashboard.', 3500.00, 'In Progress', '2026-11-27 12:24:05');


CREATE TABLE `project_requirement` (
  `RequirementID` int(11) NOT NULL,
  `ProjectID` int(11) NOT NULL,
  `SkillID` int(11) NOT NULL,
  `RequirementDetails` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `project_requirement` (`RequirementID`, `ProjectID`, `SkillID`, `RequirementDetails`) VALUES
(1, 1, 1, 'Model accuracy above 88% with ROC-AUC evaluation report'),
(2, 1, 6, 'Feature engineering and customer cohort analysis included'),
(3, 2, 2, 'Support bilingual intents and fallback to human agent'),
(4, 2, 7, 'REST API integration ready for web widget'),
(5, 3, 3, 'High recall rate with explainable Grad-CAM heatmaps'),
(6, 4, 9, 'Low-latency scoring under 100ms per transaction'),
(7, 5, 5, 'Rubric-based scoring with transparent feedback notes'),
(8, 6, 4, 'Quantized model suitable for low-bandwidth mobile inference'),
(9, 7, 5, 'Grounded responses using verified destination data'),
(10, 8, 10, 'Automated weekly retraining pipeline and dashboard'),
(11, 11, 3, 'Python , PyTorch, OpenCV, Docker or  FastAPI');


CREATE TABLE `project_submission` (
  `SubmissionID` int(11) NOT NULL,
  `AssignmentID` int(11) NOT NULL,
  `FreelancerID` int(11) NOT NULL,
  `OriginalFileName` varchar(255) NOT NULL,
  `FilePath` varchar(500) NOT NULL,
  `SubmissionMessage` text DEFAULT NULL,
  `Status` varchar(30) NOT NULL DEFAULT 'Pending Review',
  `ClientFeedback` text DEFAULT NULL,
  `SubmittedAt` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO `project_submission` (`SubmissionID`, `AssignmentID`, `FreelancerID`, `OriginalFileName`, `FilePath`, `SubmissionMessage`, `Status`, `ClientFeedback`, `SubmittedAt`) VALUES
(1, 11, 11, 'screenshots.pdf', 'uploads/deliveries/cf5609aa1382fb86e2785def9cbac7d3.pdf', 'This is my completed project submission.', 'Pending Review', NULL, '2026-12-01 23:37:01');



CREATE TABLE `proposal` (
  `ProposalID` int(11) NOT NULL,
  `ProjectID` int(11) NOT NULL,
  `FreelancerID` int(11) NOT NULL,
  `ProposalAmount` decimal(10,2) NOT NULL,
  `ProposalDate` date NOT NULL,
  `Status` varchar(30) NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `proposal` (`ProposalID`, `ProjectID`, `FreelancerID`, `ProposalAmount`, `ProposalDate`, `Status`) VALUES
(1, 1, 1, 1750.00, '2026-11-01', 'Pending'),
(2, 2, 2, 2150.00, '2026-11-02', 'Accepted'),
(3, 3, 3, 3400.00, '2026-11-03', 'Pending'),
(4, 4, 5, 2750.00, '2026-10-10', 'Accepted'),
(5, 5, 4, 1550.00, '2026-11-05', 'Pending'),
(6, 6, 7, 2350.00, '2026-11-06', 'Accepted'),
(7, 7, 4, 1900.00, '2026-11-08', 'Pending'),
(8, 8, 6, 2050.00, '2026-10-12', 'Accepted'),
(9, 9, 8, 2500.00, '2026-11-10', 'Pending'),
(10, 10, 9, 3100.00, '2026-11-12', 'Accepted'),
(11, 1, 11, 10.00, '2026-11-27', 'Pending'),
(12, 11, 11, 3000.00, '2026-11-27', 'Accepted');


CREATE TABLE `review` (
  `ReviewID` int(11) NOT NULL,
  `AssignmentID` int(11) NOT NULL,
  `Rating` int(11) NOT NULL,
  `Comment` text DEFAULT NULL,
  `ReviewType` varchar(30) NOT NULL DEFAULT 'Client to Freelancer',
  `ReviewDate` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


INSERT INTO `review` (`ReviewID`, `AssignmentID`, `Rating`, `Comment`, `ReviewType`, `ReviewDate`) VALUES
(1, 2, 5, 'Great fraud detection accuracy and clean documentation.', 'Client to Freelancer', '2026-11-16'),
(2, 2, 5, 'Clear requirements and prompt milestone approvals.', 'Freelancer to Client', '2026-11-16'),
(3, 4, 5, 'Forecasting model helped reduce stockouts significantly.', 'Client to Freelancer', '2026-11-19'),
(4, 4, 4, 'Good collaboration; dataset needed minor cleaning.', 'Freelancer to Client', '2026-11-19'),
(5, 1, 4, 'Strong early prototype for the bilingual chatbot.', 'Client to Freelancer', '2026-11-14'),
(6, 3, 5, 'Leaf disease classifier works smoothly on test images.', 'Client to Freelancer', '2026-11-17'),
(7, 5, 4, 'Solid load forecasting baseline with clear API endpoints.', 'Client to Freelancer', '2026-11-20'),
(8, 6, 4, 'Well-structured project brief and timely responses.', 'Freelancer to Client', '2026-11-12'),
(9, 7, 5, 'Helpful feedback during model validation phase.', 'Freelancer to Client', '2026-11-15'),
(10, 8, 4, 'Smooth communication throughout the sprint.', 'Freelancer to Client', '2026-11-18');


ALTER TABLE `ai_service`
  ADD PRIMARY KEY (`ServiceID`),
  ADD UNIQUE KEY `ServiceName` (`ServiceName`);


ALTER TABLE `ai_skill`
  ADD PRIMARY KEY (`SkillID`),
  ADD UNIQUE KEY `SkillName` (`SkillName`);

ALTER TABLE `assignment`
  ADD PRIMARY KEY (`AssignmentID`),
  ADD UNIQUE KEY `ProposalID` (`ProposalID`);

ALTER TABLE `client`
  ADD PRIMARY KEY (`ClientID`),
  ADD UNIQUE KEY `Email` (`Email`);

ALTER TABLE `client_payment_account`
  ADD PRIMARY KEY (`AccountID`),
  ADD KEY `ClientID` (`ClientID`);

ALTER TABLE `freelancer`
  ADD PRIMARY KEY (`FreelancerID`),
  ADD UNIQUE KEY `Email` (`Email`);

ALTER TABLE `freelancer_service`
  ADD PRIMARY KEY (`FreelancerID`,`ServiceID`),
  ADD KEY `fk_fservice_service` (`ServiceID`);

ALTER TABLE `freelancer_skill`
  ADD PRIMARY KEY (`FreelancerID`,`SkillID`),
  ADD KEY `fk_fskill_skill` (`SkillID`);

ALTER TABLE `freelancer_withdrawal`
  ADD PRIMARY KEY (`WithdrawalID`),
  ADD KEY `FreelancerID` (`FreelancerID`);

ALTER TABLE `payment`
  ADD PRIMARY KEY (`PaymentID`),
  ADD KEY `fk_payment_assignment` (`AssignmentID`);

ALTER TABLE `project`
  ADD PRIMARY KEY (`ProjectID`),
  ADD KEY `fk_project_client` (`ClientID`);

ALTER TABLE `project_requirement`
  ADD PRIMARY KEY (`RequirementID`),
  ADD UNIQUE KEY `uq_project_skill_req` (`ProjectID`,`SkillID`),
  ADD KEY `fk_req_skill` (`SkillID`);

ALTER TABLE `project_submission`
  ADD PRIMARY KEY (`SubmissionID`),
  ADD KEY `idx_submission_assignment` (`AssignmentID`,`SubmissionID`),
  ADD KEY `fk_submission_freelancer` (`FreelancerID`);

ALTER TABLE `proposal`
  ADD PRIMARY KEY (`ProposalID`),
  ADD KEY `fk_proposal_project` (`ProjectID`),
  ADD KEY `fk_proposal_freelancer` (`FreelancerID`);

ALTER TABLE `review`
  ADD PRIMARY KEY (`ReviewID`),
  ADD KEY `fk_review_assignment` (`AssignmentID`);

ALTER TABLE `ai_service`
  MODIFY `ServiceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

ALTER TABLE `ai_skill`
  MODIFY `SkillID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

ALTER TABLE `assignment`
  MODIFY `AssignmentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

ALTER TABLE `client`
  MODIFY `ClientID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

ALTER TABLE `client_payment_account`
  MODIFY `AccountID` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `freelancer`
  MODIFY `FreelancerID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

ALTER TABLE `freelancer_withdrawal`
  MODIFY `WithdrawalID` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `payment`
  MODIFY `PaymentID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

ALTER TABLE `project`
  MODIFY `ProjectID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

ALTER TABLE `project_requirement`
  MODIFY `RequirementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

ALTER TABLE `project_submission`
  MODIFY `SubmissionID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

ALTER TABLE `proposal`
  MODIFY `ProposalID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

ALTER TABLE `review`
  MODIFY `ReviewID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

ALTER TABLE `assignment`
  ADD CONSTRAINT `fk_assignment_proposal` FOREIGN KEY (`ProposalID`) REFERENCES `proposal` (`ProposalID`) ON UPDATE CASCADE;

ALTER TABLE `client_payment_account`
  ADD CONSTRAINT `client_payment_account_ibfk_1` FOREIGN KEY (`ClientID`) REFERENCES `client` (`ClientID`) ON DELETE CASCADE;

ALTER TABLE `freelancer_service`
  ADD CONSTRAINT `fk_fservice_freelancer` FOREIGN KEY (`FreelancerID`) REFERENCES `freelancer` (`FreelancerID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_fservice_service` FOREIGN KEY (`ServiceID`) REFERENCES `ai_service` (`ServiceID`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `freelancer_skill`
  ADD CONSTRAINT `fk_fskill_freelancer` FOREIGN KEY (`FreelancerID`) REFERENCES `freelancer` (`FreelancerID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_fskill_skill` FOREIGN KEY (`SkillID`) REFERENCES `ai_skill` (`SkillID`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `freelancer_withdrawal`
  ADD CONSTRAINT `freelancer_withdrawal_ibfk_1` FOREIGN KEY (`FreelancerID`) REFERENCES `freelancer` (`FreelancerID`) ON DELETE CASCADE;

ALTER TABLE `payment`
  ADD CONSTRAINT `fk_payment_assignment` FOREIGN KEY (`AssignmentID`) REFERENCES `assignment` (`AssignmentID`) ON UPDATE CASCADE;

ALTER TABLE `project`
  ADD CONSTRAINT `fk_project_client` FOREIGN KEY (`ClientID`) REFERENCES `client` (`ClientID`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `project_requirement`
  ADD CONSTRAINT `fk_req_project` FOREIGN KEY (`ProjectID`) REFERENCES `project` (`ProjectID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_req_skill` FOREIGN KEY (`SkillID`) REFERENCES `ai_skill` (`SkillID`) ON UPDATE CASCADE;

ALTER TABLE `project_submission`
  ADD CONSTRAINT `fk_submission_assignment` FOREIGN KEY (`AssignmentID`) REFERENCES `assignment` (`AssignmentID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_submission_freelancer` FOREIGN KEY (`FreelancerID`) REFERENCES `freelancer` (`FreelancerID`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `proposal`
  ADD CONSTRAINT `fk_proposal_freelancer` FOREIGN KEY (`FreelancerID`) REFERENCES `freelancer` (`FreelancerID`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_proposal_project` FOREIGN KEY (`ProjectID`) REFERENCES `project` (`ProjectID`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `review`
  ADD CONSTRAINT `fk_review_assignment` FOREIGN KEY (`AssignmentID`) REFERENCES `assignment` (`AssignmentID`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;
