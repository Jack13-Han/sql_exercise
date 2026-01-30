<?php

include "conn.php";

$recordPerPage = 5;
//sql statement
$sql = "SELECT *,students.id as student_id FROM students LEFT JOIN nationality on nationality.id=students.nationality_id LEFT JOIN gender ON gender.id=students.gender_id ";

$countSql = "SELECT count(id) as total_student from students";


if (isset($_GET["search"])) {
    $search = $_GET["search"];
    $sql .= " WHERE name LIKE '%$search%'";
    $countSql .= " WHERE name LIKE '%$search%'";
}

if (isset($_GET["sort_by"]) && isset($_GET["order"])) {
    $sortBy = $_GET["sort_by"];
    $order = $_GET["order"];
    $sql .= " ORDER BY $sortBy $order ";
}


//count query 
$countQuery = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countQuery);


$totalRecordCount = $countRow["total_student"];

$totalPage=ceil($totalRecordCount / $recordPerPage);
$currentPage = isset($_GET["page"]) ? $_GET["page"] : 1;

$offset = ($currentPage - 1) * $recordPerPage;

$sql .= " limit $offset,$recordPerPage";


$start=$currentPage>3 ? $currentPage-3 : 1;
$end=$currentPage+3 < $totalPage ? $currentPage+3 : $totalPage;

//run query
$query = mysqli_query($conn, $sql);
//     print_r(mysqli_fetch_assoc($query));
// die();
?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./src/style.css">
    <title>SQL & PHP Shop</title>
</head>

<body>

<main class="max-w-[1200px] mx-auto py-10 px-50">
    <header>
        <h1 class="text-3xl font-serif font-bold">
            Backend Projects
        </h1>

        <!-- Navigation Toggle -->
        <div class="lg:hidden py-6 text-center">
            <button type="button"
                    class="py-2 px-3 inline-flex justify-center items-center gap-x-2 text-start bg-gray-800 border border-gray-800 text-white text-sm font-medium rounded-lg shadow-2xs align-middle hover:bg-gray-950 focus:outline-hidden focus:bg-gray-900 dark:bg-white dark:text-neutral-800 dark:hover:bg-neutral-200 dark:focus:bg-neutral-200"
                    aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-sidebar-content-push-to-mini-sidebar"
                    aria-label="Toggle navigation" data-hs-overlay="#hs-sidebar-content-push-to-mini-sidebar">
                Open
            </button>
        </div>
        <!-- End Navigation Toggle -->


    </header>

    <!-- Sidebar -->
    <?php include("./sidebar.php") ?>
    <!-- End Sidebar -->

    <!-- <h2 class="text-2xl font-serif font-bold">Create Products</h2> -->

    <!--Start Area Calculate  -->
    <section class="bg-gray-100 my-6 p-10 rounded-lg">
        <ol class="flex items-center whitespace-nowrap mb-5">
            <li class="inline-flex items-center">
                <a class="flex items-center text-sm text-gray-500 hover:text-blue-600 focus:outline-hidden focus:text-blue-600 dark:text-neutral-500 dark:hover:text-blue-500 dark:focus:text-blue-500"
                   href="#">
                    Home
                </a>
                <svg class="shrink-0 mx-2 size-4 text-gray-400 dark:text-neutral-600" xmlns="http://www.w3.org/2000/svg"
                     width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6"></path>
                </svg>
            </li>

            <li class="inline-flex capitalize items-center text-sm font-semibold text-gray-800 truncate dark:text-neutral-200"
                aria-current="page">
                Student list
            </li>
        </ol>

        <hr class="border-black my-4">

        <div class="flex  justify-between mb-5">
            <a href="./student_create.php" type="submit" name="calc_btn"
               class=" py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700  focus:bg-blue-700 focus:outline-hidden capitalize disabled:opacity-50 disabled:pointer-events-none">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                     stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"/>
                </svg>

                Create Student
            </a>

            <form action="./student_list.php" method="get">
                <div>
                    <label for="hs-trailing-button-add-on-with-icon-and-button" class="sr-only">Label</label>
                    <div class="relative flex rounded-lg">
                        <input type="text" name="search" value="<?= isset($_GET["search"]) ? $_GET["search"] : '' ?>"
                               id="hs-trailing-button-add-on-with-icon-and-button"
                               name="hs-trailing-button-add-on-with-icon-and-button"
                               class="py-2.5 sm:py-3 px-4 ps-11 block w-full border-gray-200 rounded-s-lg sm:text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600">
                        <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-4">
                            <svg class="shrink-0 size-4 text-gray-400 dark:text-neutral-500"
                                 xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                 stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.3-4.3"></path>
                            </svg>
                        </div>
                        <button type="submit"
                                class="py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-e-md border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none">
                            Search
                        </button>
                    </div>
                </div>
            </form>
        </div>


        <div class="text-end my-2 flex justify-end gap-3">
            <p>
                Showing result (<?= $totalRecordCount ?>)
            </p>
            <?php if (isset($_GET["search"])) : ?>

                :Search by '<?= $_GET["search"] ?>'
                <a href="student_list.php" class="flex rounded-full bg-red-300 gap-1 text-red-600 px-2 text-xs py-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                         stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                    Clear Search
                </a>
            <?php endif ?>



            <?php if (isset($_GET["sort_by"])) : ?>

                :Sort by '<?= $_GET["sort_by"] ?>' <?= $_GET["order"]== 'asc' ? 'Ascending' : 'Descending' ?>
                <a href="student_list.php" class="flex rounded-full bg-red-300 gap-1 text-red-600 px-2 text-xs py-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                         stroke="currentColor" class="size-4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                    </svg>
                    Remove Sort
                </a>
            <?php endif ?>
        </div>


        <!-- Start Table -->
        <div class="flex flex-col mb-4">
            <div class="-m-1.5 overflow-x-auto">
                <div class="p-1.5 min-w-full inline-block align-middle">
                    <div class="overflow-">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-neutral-700">
                            <thead>
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">
                                    #
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-start text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">
                                    <div class="flex gap-4 items-center">
                                        Student Information

                                        <div class="flex flex-col">
                                            <a href="./student_list.php?sort_by=name&order=asc" class="hover:bg-gray-300 p-0.5">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-3">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                                                </svg>

                                            </a>
                                            <a href="./student_list.php?sort_by=name&order=desc" class="hover:bg-gray-300 p-0.5">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-3">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                                </svg>

                                            </a>
                                        </div>
                                    </div>
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">
                                    Birthday
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">
                                    Pocket Money
                                </th>

                                <th scope="col"
                                    class="px-6 py-3 text-end text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">
                                    Created At
                                </th>
                                <th scope="col"
                                    class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase dark:text-neutral-500">
                                    Action
                                </th>

                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-neutral-700">

                            <?php


                            while ($row = mysqli_fetch_assoc($query)):
                                ?>


                                <tr class="hover:bg-gray-100 dark:hover:bg-neutral-700">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800 dark:text-neutral-200"><?= $row["student_id"] ?></td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">
                                        <span class="block mb-2"> <?= $row["name"] ?></span>

                                        <span class="text-sm bg-cyan-300 text-gray-900 px-3 py-1 rounded-full"><?= $row["type"] ?></span>
                                        <span class="text-sm bg-cyan-300 text-gray-900 px-3 py-1 rounded-full"><?= $row["nation"] ?></span>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-800 dark:text-neutral-200">

                                        <?= date("d M Y", strtotime($row["date_of_birth"])) ?>
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-end text-sm text-gray-800 dark:text-neutral-200"><?= $row["pocket_money"] ?></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-end text-sm text-gray-800 dark:text-neutral-200">
                                        <?= date("d M Y", strtotime($row["created_at"])) ?>
                                        <br>
                                        <?= date("h: m A", strtotime($row["created_at"])) ?>

                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-end text-sm font-medium">

                                        <div class="inline-flex rounded-lg shadow-2xs">


                                            <a type="button"
                                               class="py-3 px-4 inline-flex items-center gap-x-2 -ms-px first:rounded-s-lg first:ms-0 last:rounded-e-lg text-sm font-medium focus:z-10 border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800"
                                               href="./student_edit.php?row_id=<?= $row["student_id"] ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                     stroke-width="1.5" stroke="currentColor" class="size-4">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/>
                                                </svg>

                                            </a>

                                            <a type="button"
                                               class=" py-3 px-4 inline-flex items-center gap-x-2 -ms-px first:rounded-s-lg first:ms-0 last:rounded-e-lg text-sm font-medium focus:z-10 border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800"
                                               onclick="return confirm('Are You sure to delete <?= $row['name'] ?>??')"
                                               href="./student_delete.php?row_id=<?= $row["student_id"] ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                     stroke-width="1.5" stroke="currentColor"
                                                     class="size-4 stroke-red-700">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                                </svg>

                                            </a>


                                            <a type="button"
                                               class=" py-3 px-4 inline-flex items-center gap-x-2 -ms-px first:rounded-s-lg first:ms-0 last:rounded-e-lg text-sm font-medium focus:z-10 border border-gray-200 bg-white text-gray-800 shadow-2xs hover:bg-gray-50 focus:outline-hidden focus:bg-gray-50 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-white dark:hover:bg-neutral-800 dark:focus:bg-neutral-800"
                                               href="./enroll_create.php?row_id=<?= $row["student_id"] ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 stroke-emerald-500">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                </svg>


                                            </a>

                                        </div>
                                    </td>

                                </tr>

                            <?php endwhile; ?>

                            <?php if ($query->num_rows == 0) : ?>
                                <tr class="my-4">
                                    <td colspan="6" class="text-center py-4 px-6  text-red-700">There is no Student</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pagination -->


        <?php
        //Record Per Page



        //Total Record

        ?>
        <nav class="flex items-center justify-center gap-x-1" aria-label="Pagination">
            <a href="./student_list.php?page=<?= $currentPage>2 ? $currentPage-1 :1  ?> & <?=isset($_GET['search']) ? 'search='.$_GET['search']:'' ?>" class="min-h-9.5 min-w-9.5 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-white/10 dark:focus:bg-white/10" aria-label="Previous">
                <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m15 18-6-6 6-6"></path>
                </svg>
                <span>Previous</span>
            </a>
            <div class="flex items-center gap-x-1">


                <?php for ($i = $start; $i <= $end; $i++) : ?>
                <a href="./student_list.php?page=<?= $i ?> & <?=isset($_GET['search']) ? 'search='.$_GET['search']:'' ?>" class=" <?= $i==$currentPage ? 'bg-violet-500 border-b-gray-300':'' ?> min-h-9.5 min-w-9.5 flex justify-center items-center  text-gray-800 hover:bg-gray-500 py-2 px-3 text-sm rounded-lg focus:outline-hidden focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-white/10 dark:focus:bg-white/10" aria-current="page">
                    <?= $i ?>
                </a>
                <?php endfor ;?>

            </div>
            <a href="./student_list.php?page=<?= $currentPage+1 < $end ? $currentPage+1:$end ?> & <?=isset($_GET['search']) ? 'search='.$_GET['search']:'' ?>" class="min-h-9.5 min-w-9.5 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm rounded-lg text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:hover:bg-white/10 dark:focus:bg-white/10" aria-label="Next">
                <span>Next</span>
                <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m9 18 6-6-6-6"></path>
                </svg>
            </a>
        </nav>
        <!-- End Pagination -->
        <!-- End Table -->
    </section>
    <!-- End Area Calculate -->


</main>
<script src="./node_modules/preline/dist/preline.js"></script>
</body>

</html>