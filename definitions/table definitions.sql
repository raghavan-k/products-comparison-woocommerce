$createtabletemplatenames = $sqlconnec->prepare('CREATE TABLE `wp_woo_compareprint_template_names` (
  `id` int(11) NOT NULL,
  `categoryid` int(11) NOT NULL,
  `templatename` varchar(100) NOT NULL,
  `iftemplatesaved` varchar(10) NOT NULL
) ');
$createtabletemplatenames->execute();



$createtabletemplatenames = $sqlconnec->prepare('INSERT INTO `wp_woo_compareprint_template_names` (`id`, `categoryid`, `templatename`, `iftemplatesaved`) VALUES
(17, 0, 'temporary template', 'no'),
(16, 30, 'name of template:electronic components', 'yes')');
$createtabletemplatenames->execute();


$currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_template_names`
  ADD PRIMARY KEY (`categoryid`),
  ADD UNIQUE KEY `id` (`id`)');
$currentsqlstmt->execute();


$currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_template_names`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;');
$currentsqlstmt->execute();


$currentsqlstmt = $sqlconnec->prepare('CREATE TABLE `wp_woo_compareprint_template_names_temp` (
  `id` int(11) NOT NULL,
  `categoryid` int(11) NOT NULL,
  `templatename` varchar(100) NOT NULL,
  `iftemplatesaved` varchar(10) NOT NULL
) ');
$currentsqlstmt->execute();


$currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_template_names_temp`
  ADD UNIQUE KEY `id` (`id`);');
$currentsqlstmt->execute();

$currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_template_names_temp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=161;');
$currentsqlstmt->execute();


$currentsqlstmt = $sqlconnec->prepare('CREATE TABLE `wp_woo_compareprint_rowtemplate` (
  `id` int(11) NOT NULL,
  `nameofrow` varchar(100) NOT NULL,
  `templateid` int(11) NOT NULL,
  `orderui` int(11) NOT NULL,
  `templatetype` varchar(50) NOT NULL,
  `parent` int(11) DEFAULT NULL,
  `templatetypeexpanded` varchar(50) DEFAULT NULL,
  `producttype` varchar(50) DEFAULT NULL,
  `producttypeexpanded` varchar(50) DEFAULT NULL
) ');
$currentsqlstmt->execute();


$currentsqlstmt = $sqlconnec->prepare('INSERT INTO `wp_woo_compareprint_rowtemplate` (`id`, `nameofrow`, `templateid`, `orderui`, `templatetype`, `parent`, `templatetypeexpanded`, `producttype`, `producttypeexpanded`) VALUES
(51, 'root node', 0, 1, 'heading', 0, NULL, NULL, NULL),
(52, 'Text 1-1', 0, 2, 'text', 1, NULL, NULL, NULL),
(53, 'Node 1-2', 0, 3, 'heading', 1, NULL, NULL, NULL),
(54, 'Text 1-2-1', 0, 4, 'text', 3, NULL, NULL, NULL);');
$currentsqlstmt->execute();

$currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_rowtemplate`
  ADD PRIMARY KEY (`templateid`,`orderui`),
  ADD UNIQUE KEY `id` (`id`);');
$currentsqlstmt->execute();

$currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_rowtemplate`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;');
$currentsqlstmt->execute();

  
$currentsqlstmt = $sqlconnec->prepare('CREATE TABLE `wp_woo_compareprint_rowtemplate_temp` (
  `id` int(11) NOT NULL,
  `nameofrow` varchar(100) NOT NULL,
  `templateid` int(11) NOT NULL,
  `orderui` int(11) NOT NULL,
  `orderuisaved` int(11) NOT NULL,
  `templatetype` varchar(50) NOT NULL,
  `parent` int(11) DEFAULT NULL,
  `templatetypeexpanded` varchar(50) DEFAULT NULL,
  `producttype` varchar(50) DEFAULT NULL,
  `producttypeexpanded` varchar(50) DEFAULT NULL
) ');
$currentsqlstmt->execute();


$currentsqlstmt = $sqlconnec->prepare('INSERT INTO `wp_woo_compareprint_rowtemplate_temp` (`id`, `nameofrow`, `templateid`, `orderui`, `orderuisaved`, `templatetype`, `parent`, `templatetypeexpanded`, `producttype`, `producttypeexpanded`) VALUES
(51, 'root node', 17, 1, 0, 'heading', 0, NULL, NULL, NULL),
(52, 'Text 1-1', 17, 2, 0, 'text', 1, NULL, NULL, NULL),
(53, 'Node 1-2', 17, 3, 0, 'heading', 1, NULL, NULL, NULL),
(54, 'Text 1-2-1', 17, 4, 0, 'text', 3, NULL, NULL, NULL);');
$currentsqlstmt->execute();

$currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_rowtemplate_temp`
  ADD PRIMARY KEY (`templateid`,`orderui`),
  ADD UNIQUE KEY `id` (`id`);');
$currentsqlstmt->execute();


$currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_rowtemplate_temp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;');
$currentsqlstmt->execute();

$currentsqlstmt = $sqlconnec->prepare('CREATE TABLE `wp_woo_compareprint_products` (
  `id` int(11) NOT NULL,
  `templateid` int(11) NOT NULL,
  `productid` int(11) NOT NULL,
  `orderui` int(11) NOT NULL,
  `ordervalue` varchar(1000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;');
$currentsqlstmt->execute();

$currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_products`
  ADD PRIMARY KEY (`id`);');
$currentsqlstmt->execute();

ALTER TABLE `wp_woo_compareprint_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;');
$currentsqlstmt->execute();

$currentsqlstmt = $sqlconnec->prepare('CREATE TABLE `wp_woo_compareprint_products_temp` (
  `id` int(11) NOT NULL,
  `templateid` int(11) NOT NULL,
  `productid` int(11) NOT NULL,
  `orderui` int(11) NOT NULL,
  `orderuisaved` int(11) NOT NULL,
  `ordervalue` varchar(1000) NOT NULL
) ');
$currentsqlstmt->execute();

$currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_products_temp`
  ADD PRIMARY KEY (`templateid`,`productid`,`orderui`),
  ADD UNIQUE KEY `id` (`id`);');
$currentsqlstmt->execute();

$currentsqlstmt = $sqlconnec->prepare('ALTER TABLE `wp_woo_compareprint_products_temp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;');
$currentsqlstmt->execute();
