<?php
// Quản lý nhân viên
// : Nhân viên Office, Quản lý, Nhân viên sản phẩm
// Tính lương
abstract class Employee {
protected $id;
protected $name;
protected $salary;
public function __construct($id, $name) {
$this->id = $id;
$this->name = $name;
}
abstract public function calculateSalary();
public function getSalary() {
return $this->salary;
}
public function display() {
echo "ID: {$this->id}, Name: {$this->name}, Salary: " . number_format($this->salary) . " VND\n";
}
}
interface Bonus {
public function getBonus();
}
class OfficeEmployee extends Employee {
private $workingDays;
public function __construct($id, $name, $workingDays) {
parent::__construct($id, $name);
$this->workingDays = $workingDays;
}
public function calculateSalary() {
$this->salary = $this->workingDays * 200000;
}
}
class ProductionEmployee extends Employee implements Bonus {
private $products;
public function __construct($id, $name, $products) {
parent::__construct($id, $name);
$this->products = $products;
}
public function calculateSalary() {
$this->salary = $this->products * 50000;
}
public function getBonus() {
return ($this->products > 80) ? 2000000 : 0;
}
public function display() {
parent::display();
echo "  ➤ Bonus: " . number_format($this->getBonus()) . " VND\n";
}
}
class Manager extends Employee implements Bonus {
private $coefficient;
private $allowance;
public function __construct($id, $name, $coefficient, $allowance) {
parent::__construct($id, $name);
$this->coefficient = $coefficient;
$this->allowance = $allowance;
}
public function calculateSalary() {
$this->salary = $this->coefficient * 5000000 + $this->allowance;
}
public function getBonus() {
return $this->coefficient >= 2.5 ? 5000000 : 2000000;
}
public function display() {
parent::display();
echo "  ➤ Allowance: " . number_format($this->allowance) . " VND, Bonus: " . number_format($this->getBonus()) . " VND\n";
}
}
class EmployeeManager {
private $employees = [];
public function addEmployee(Employee $emp) {
$emp->calculateSalary();
$this->employees[] = $emp;
}
public function displayAll() {
foreach ($this->employees as $emp) {
$emp->display();
echo "---------------------------------\n";
}
}
public function getTotalIncome() {
$total = 0;
foreach ($this->employees as $emp) {
$total += $emp->getSalary();
if ($emp instanceof Bonus) {
$total += $emp->getBonus();
}
}
return $total;
}
}
// --- Demo ---
$manager = new EmployeeManager();
$manager->addEmployee(new OfficeEmployee(1, "An", 20));
$manager->addEmployee(new ProductionEmployee(2, "Bình", 100));
$manager->addEmployee(new Manager(3, "Chi", 2.8, 3000000));
echo "📋 Danh sách nhân viên:\n";
$manager->displayAll();
echo "💰 Tổng thu nhập (gồm thưởng): " . number_format($manager->getTotalIncome()) . " VND\n";
// --- Bài tập ---
// | Mặt hàng nhập khẩu                                        | Thuế GTGT |
// | --------------------------------------------------------- | --------- |
// | Hàng tiêu dùng thông thường (quần áo, điện tử…)           | 10%       |
// | Một số lương thực, thực phẩm thiết yếu (gạo, ngô, rau củ) | 5%        |
// | Sách, giáo trình, vật tư y tế                             | 5%        |
// | Hàng xuất khẩu lại, miễn thuế                             | 0%        |