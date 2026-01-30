<?php

require_once "conn.php";

// print_r($id);

?>

<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./src/style.css">
    <title>Edit</title>
</head>

<body>

    <!-- <h2>Edit Product</h2> -->

    <?php
    $id = $_GET["row_id"];

    $sql = "SELECT * FROM batches WHERE id = $id;";

    $query = mysqli_query($conn, $sql);

    $row = mysqli_fetch_assoc($query);


    ?>


    <main class="max-w-[1200px] mx-auto py-10 px-50">
        <header>
            <h1 class="text-3xl font-serif font-bold">
                Backend Projects
            </h1>

            <!-- Navigation Toggle -->
            <div class="lg:hidden py-6 text-center">
                <button type="button" class="py-2 px-3 inline-flex justify-center items-center gap-x-2 text-start bg-gray-800 border border-gray-800 text-white text-sm font-medium rounded-lg shadow-2xs align-middle hover:bg-gray-950 focus:outline-hidden focus:bg-gray-900 dark:bg-white dark:text-neutral-800 dark:hover:bg-neutral-200 dark:focus:bg-neutral-200" aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-sidebar-content-push-to-mini-sidebar" aria-label="Toggle navigation" data-hs-overlay="#hs-sidebar-content-push-to-mini-sidebar">
                    Open
                </button>
            </div>
            <!-- End Navigation Toggle -->


        </header>

        <!-- Sidebar -->
        <?php include("./sidebar.php") ?>
        <!-- End Sidebar -->x

        <!-- <h2 class="text-2xl font-serif font-bold">Create Products</h2> -->

        <!--Start Area Calculate  -->
        <section class="bg-gray-100 my-6 p-10 rounded-lg">
            <ol class="flex items-center whitespace-nowrap mb-5">
                <li class="inline-flex items-center">
                    <a class="flex items-center text-sm text-gray-500 hover:text-blue-600 focus:outline-hidden focus:text-blue-600 dark:text-neutral-500 dark:hover:text-blue-500 dark:focus:text-blue-500" href="index.php">
                        Home
                    </a>
                    <svg class="shrink-0 mx-2 size-4 text-gray-400 dark:text-neutral-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6"></path>
                    </svg>
                </li>

                <li class="inline-flex items-center">
                    <a class="flex items-center text-sm text-gray-500 hover:text-blue-600 focus:outline-hidden focus:text-blue-600 dark:text-neutral-500 dark:hover:text-blue-500 dark:focus:text-blue-500" href="./bath_list.php">
                        Manage Bath
                    </a>
                    <svg class="shrink-0 mx-2 size-4 text-gray-400 dark:text-neutral-600" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6"></path>
                    </svg>
                </li>

                <li class="inline-flex items-center text-sm font-semibold text-gray-800 truncate dark:text-neutral-200" aria-current="page">
                    Edit Baths
                </li>
            </ol>

            <hr class="border-black my-4">

            <div>
                <form action="./bath_update.php" method="post">
                    <input type="hidden" name="row_id" value="<?= $row["id"] ?>">
                    <div class="flex flex-col gap-3">
                        <div class="max-w-sm">
                            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Bath Name</label>
                            <input type="text" value="<?= $row["name"] ?>" id="input-label" name="name" class="py-2.5 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" required placeholder="Enter Your Bath Name">
                        </div>

                        <div class="max-w-sm">
                            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Select Course</label>
                            <select name="course_id" class="py-3 px-4 pe-9 block w-full border-gray-200 rounded-lg text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600">
                                <option selected="">Select Your Courses...</option>
                                <?php

                                $sql = "SELECT * FROM courses";
                                $query = mysqli_query($conn, $sql);

                                while ($course = mysqli_fetch_assoc($query)):

                                ?>


                                    <option value="<?= $course["id"] ?>" <?= $course["id"] ==$row["course_id"] ? "selected": "" ?>>  <?= $course["title"]  ?></option>

                                <?php endwhile ?>

                            </select>
                        </div>

                        <div class="max-w-sm">
                            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Start time</label>
                            <input type="date" value="<?= $row["start_date"] ?>" id="input-label" name="start_date" class="py-2.5 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="start Date">
                        </div>

                        <div class="flex gap-4">
                            <div class="w-full">
                                <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Start Time</label>
                                <input type="time" id="input-label" value="<?= $row["start_time"] ?>" name="start_time" class="py-2.5 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="start Time">
                            </div>

                            <div class="w-full">
                                <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">End time</label>
                                <input type="time" id="input-label" value="<?= $row["end_time"] ?>" name="end_time" class="py-2.5 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="End Time ">
                            </div>
                        </div>


                        <div class="max-w-sm">
                            <label for="input-label" class="block text-sm font-medium mb-2 dark:text-white">Student Limit</label>
                            <input type="number" id="input-label" value="<?= $row["student_limit"] ?>" name="student_limit" class="py-2.5 sm:py-3 px-4 block w-full border-gray-200 rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none dark:bg-neutral-900 dark:border-neutral-700 dark:text-neutral-400 dark:placeholder-neutral-500 dark:focus:ring-neutral-600" placeholder="Student Limit ">
                        </div>

                        <div class="flex items-center gap-x-3 py-3">
                            <label for="hs-valid-toggle-switch" class="relative inline-block w-11 h-6 cursor-pointer">
                                <input type="checkbox" name="is_register_open" id="hs-valid-toggle-switch" value="1" class="peer sr-only" 
                                <?= $row["is_register_open"]==1 ? "checked":"" ?>>
                                <span class="absolute inset-0 bg-gray-200 rounded-full transition-colors duration-200 ease-in-out peer-checked:bg-teal-600 dark:bg-neutral-700 dark:peer-checked:bg-teal-500 peer-disabled:opacity-50 peer-disabled:pointer-events-none"></span>
                                <span class="absolute top-1/2 start-0.5 -translate-y-1/2 size-5 bg-white rounded-full shadow-xs transition-transform duration-200 ease-in-out peer-checked:translate-x-full dark:bg-neutral-400 dark:peer-checked:bg-white"></span>
                            </label>
                            <label for="hs-valid-toggle-switch" class="text-sm text-gray-500 dark:text-neutral-400">Register open</label>
                        </div>


                        <button type="submit" name="calc_btn" class=" py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden  disabled:opacity-50 disabled:pointer-events-none">
                            Update Batch
                        </button>
                    </div>
                </form>
            </div>

        </section>
        <!-- End Area Calculate -->


        <!-- Start Table -->




        <!-- End Table -->



    </main>
    <script src="./node_modules/preline/dist/preline.js"></script>
    <!-- End Area Calculate -->
</body>

</html>