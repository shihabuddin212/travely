<?php

namespace App\Models;

class BusSchedule extends BaseModel
{
    protected string $table = 'bus_schedules';

    public function search(string $from, string $to, string $date): array
    {
        $sql = "SELECT 
                    bs.*,
                    br.origin,
                    br.destination,
                    bo.name as operator_name
                FROM bus_schedules bs
                JOIN bus_routes br ON bs.route_id = br.id
                JOIN bus_operators bo ON br.operator_id = bo.id
                WHERE br.origin LIKE :from
                AND br.destination LIKE :to
                AND bs.status = 'active'
                AND br.status = 'active'
                ORDER BY bs.departure_time";

        return $this->db->fetchAll($sql, [
            'from' => "%{$from}%",
            'to' => "%{$to}%"
        ]);
    }

    public function getAvailableSeats(int $scheduleId, string $date): array
    {
        $sql = "SELECT seat_no, status 
                FROM bus_seats 
                WHERE schedule_id = :schedule_id 
                AND journey_date = :date
                ORDER BY seat_no";

        return $this->db->fetchAll($sql, [
            'schedule_id' => $scheduleId,
            'date' => $date
        ]);
    }
}
