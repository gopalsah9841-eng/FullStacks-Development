<?php
require_once __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require_once __DIR__ . '/blade.php';
require_once __DIR__ . '/functions.php';

//  1. Read what the visitor typed in the URl
$search  = trim($_GET['q'] ?? '');                      // ?q=python
$filter  = trim($_GET['filter'] ?? '');                 // ?filter=Beginner
$page    = max(1, (int) ($_GET['page'] ?? 1));          // ?page=2
$perPage = 3;   // small so you can see pagination with a few courses (change to 10 later)

//  2. Build the WHERE part 
$where  = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.title LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($filter !== '') {
    $where[] = 'c.level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql  = ' FROM Courses c';

//  3. Count matching rows, then work out the pages
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages   = max(1, (int) ceil($totalRecords / $perPage));
$page         = min($page, $totalPages);
$offset       = ($page - 1) * $perPage;

//  4. Get only the rows for this page 
$sql = 'SELECT c.course_id, c.title, c.level, c.length, c.MainImage'
     . $fromSql . $whereSql
     . ' ORDER BY c.course_id DESC LIMIT :limit OFFSET :offset';
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

// 5. Data for the filter dropdown and the summary sections 
$levels = $pdo->query('SELECT level FROM Levels ORDER BY level')->fetchAll(PDO::FETCH_COLUMN);

// The glance list and total must cover ALL courses, not just this page
$allCourses      = $pdo->query('SELECT course_id, title, level, length, MainImage FROM Courses ORDER BY course_id DESC')->fetchAll();
$beginnerCourses = getCoursesByLevel($allCourses, 'Beginner');
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks      = getTotalWeeks($allCourses);

// Page links for the view: the number, the address and which one is current
$pagination = [];
if ($totalPages > 1) {
    for ($i = 1; $i <= $totalPages; $i++) {
        $linkParams = ['page' => $i];
        if ($search !== '') {
            $linkParams['q'] = $search;
        }
        if ($filter !== '') {
            $linkParams['filter'] = $filter;
        }
        $pagination[] = [
            'number'  => $i,
            'url'     => 'index.php?' . http_build_query($linkParams) . '#courses',
            'current' => $i === $page,
        ];
    }
}

$totalStudyTime = formatDuration($totalWeeks);

echo $blade->run('index', [
    'search'          => $search,
    'filter'          => $filter,
    'levels'          => $levels,
    'rows'            => $rows,
    'totalRecords'    => $totalRecords,
    'page'            => $page,
    'totalPages'      => $totalPages,
    'pagination'      => $pagination,
    'beginnerCourses' => $beginnerCourses,
    'courseSummaries' => $courseSummaries,
    'totalStudyTime'  => $totalStudyTime,
]);